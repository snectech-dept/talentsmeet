<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Slot;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CoordinatorEventController extends Controller
{
    /**
     * List all events assigned to the logged-in coordinator.
     */
    public function index()
    {
        $events = $this->getAssignedEvents();

        return view('coordinator.events.index', compact('events'));
    }

    /**
     * Coordinator Scan landing: select an assigned event or open the first assigned event.
     */
    public function scanSelector(Request $request)
    {
        $events = $this->getAssignedEvents();

        if ($request->filled('event_id')) {
            $selected = $events->firstWhere('id', (int) $request->event_id);
            if ($selected) {
                return redirect()->route('coordinator.events.scan', $selected);
            }
        }

        if ($events->isNotEmpty()) {
            $preferred = $events->firstWhere('event_mode', 'stage') ?? $events->first();
            return redirect()->route('coordinator.events.scan', $preferred);
        }

        return view('coordinator.events.scan-empty');
    }

    /**
     * Show participants for a given event.
     */
    public function show(Event $event)
    {
        $this->authorizeCoordinatorEvent($event);

        $participants = EventParticipant::with(['student', 'institution', 'slot'])
            ->where('event_id', $event->id)
            ->orderBy('id', 'asc')
            ->get();

        $slotState = $this->buildEventSlotState($event, $participants);

        $statuses = [
            'registered' => 'Registered',
            'attended' => 'Attended',
            'absent' => 'Absent',
            'disqualified' => 'Disqualified',
        ];

        return view('coordinator.events.show', [
            'event' => $event,
            'participants' => $participants,
            'statuses' => $statuses,
            'allSlots' => $slotState['all_slots'],
            'availableSlots' => $slotState['available_slots'],
        ]);
    }

    /**
     * Show QR Scan & Slot Spinner page for a given event.
     */
    public function scan(Event $event)
    {
        $this->authorizeCoordinatorEvent($event);

        $assignedEvents = $this->getAssignedEvents();
        $participants = EventParticipant::with(['student.category', 'institution', 'slot'])
            ->where('event_id', $event->id)
            ->orderBy('id', 'asc')
            ->get();

        $slotState = $this->buildEventSlotState($event, $participants);

        return view('coordinator.events.scan', [
            'event' => $event,
            'assignedEvents' => $assignedEvents,
            'participants' => $participants,
            'allSlots' => $slotState['all_slots'],
            'availableSlots' => $slotState['available_slots'],
            'participantsPayload' => $this->formatParticipantsPayload($participants),
        ]);
    }

    /**
     * Process scanned student QR code and automatically assign a random available slot.
     */
    public function scanAssign(Request $request, Event $event)
    {
        $this->authorizeCoordinatorEvent($event);

        $request->validate([
            'qr_input' => 'required|string|max:500',
            'mark_attended' => 'nullable|boolean',
        ]);

        $token = $this->extractQrToken($request->input('qr_input'));

        $student = Student::with(['institution', 'category'])
            ->where('qr_token', $token)
            ->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid QR code. Student not found.',
            ], 404);
        }

        $participant = EventParticipant::with('slot')
            ->where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->first();

        if (!$participant) {
            $chest = $student->chest_no ? " (Chest No: {$student->chest_no})" : '';
            return response()->json([
                'status' => 'error',
                'message' => "{$student->name}{$chest} is not registered for {$event->name}.",
            ], 422);
        }

        if ($participant->slot && !empty($participant->slot->slot_no)) {
            $participants = $this->loadEventParticipants($event);
            $slotState = $this->buildEventSlotState($event, $participants);

            return response()->json([
                'status' => 'already_assigned',
                'message' => "{$student->name} already has Slot {$participant->slot->slot_no}.",
                'assigned_slot' => strtoupper($participant->slot->slot_no),
                'student' => [
                    'id' => $student->id,
                    'name' => $student->name,
                    'chest_no' => $student->chest_no,
                    'institution' => $student->institution?->name,
                    'section' => $student->category?->name,
                ],
                'available_slots' => $slotState['available_slots'],
                'all_slots' => $slotState['all_slots'],
                'participants' => $this->formatParticipantsPayload($participants),
            ]);
        }

        $markAttended = $request->boolean('mark_attended', false);

        $result = DB::transaction(function () use ($event, $participant, $student, $markAttended) {
            $participants = EventParticipant::with(['student', 'slot'])
                ->where('event_id', $event->id)
                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->get();

            $slotState = $this->buildEventSlotState($event, $participants);
            $slotsBefore = $slotState['available_slots'];

            if (empty($slotsBefore)) {
                return [
                    'error' => 'No available slots left to assign in this event.',
                ];
            }

            $pickedSlot = $slotsBefore[random_int(0, count($slotsBefore) - 1)];

            Slot::updateOrCreate(
                ['participant_id' => $participant->id],
                [
                    'student_id' => $student->id,
                    'slot_no' => $pickedSlot,
                ]
            );

            if ($markAttended && $participant->status === 'registered') {
                $participant->update(['status' => 'attended']);
            }

            $autoAssignedLast = $this->autoAssignLastParticipant($event);

            $freshParticipants = $this->loadEventParticipants($event);
            $freshState = $this->buildEventSlotState($event, $freshParticipants);

            return [
                'assigned_slot' => $pickedSlot,
                'slots_before' => $slotsBefore,
                'auto_assigned_last' => $autoAssignedLast,
                'available_slots' => $freshState['available_slots'],
                'all_slots' => $freshState['all_slots'],
                'participants' => $this->formatParticipantsPayload($freshParticipants),
            ];
        });

        if (!empty($result['error'])) {
            return response()->json([
                'status' => 'error',
                'message' => $result['error'],
            ], 422);
        }

        return response()->json([
            'status' => 'assigned',
            'message' => "Assigned Slot {$result['assigned_slot']} to {$student->name}.",
            'assigned_slot' => $result['assigned_slot'],
            'slots_before' => $result['slots_before'],
            'auto_assigned_last' => $result['auto_assigned_last'],
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'chest_no' => $student->chest_no,
                'institution' => $student->institution?->name,
                'section' => $student->category?->name,
            ],
            'available_slots' => $result['available_slots'],
            'all_slots' => $result['all_slots'],
            'participants' => $result['participants'],
        ]);
    }

    /**
     * Update participant status (attended/absent/disqualified).
     */
    public function updateStatus(Request $request, EventParticipant $participant)
    {
        $this->authorizeCoordinatorEvent($participant->event);

        $request->validate([
            'status' => 'required|string|in:registered,attended,absent,disqualified',
        ]);

        $participant->update(['status' => $request->status]);

        return back()->with('success', 'Participant status updated successfully.');
    }

    /**
     * Detailed event view.
     */
    public function view(Event $event)
    {
        $this->authorizeCoordinatorEvent($event);

        $event->load(['categories', 'venues', 'rules', 'eligibilities', 'judges', 'coordinators', 'pointsCategory']);
        return view('coordinator.events.view', compact('event'));
    }

    /**
     * Assign or update slot number manually for a participant.
     */
    public function updateSlot(Request $request, EventParticipant $participant)
    {
        $event = $participant->event;
        $this->authorizeCoordinatorEvent($event);

        $request->validate([
            'slot_no' => 'required|string|max:20',
        ]);

        $slotNo = strtoupper(trim($request->slot_no));

        $result = DB::transaction(function () use ($event, $participant, $slotNo) {
            $participants = EventParticipant::with(['student', 'slot'])
                ->where('event_id', $event->id)
                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->get();

            $conflict = $participants->first(function ($p) use ($participant, $slotNo) {
                return $p->id !== $participant->id
                    && $p->slot
                    && strtoupper(trim($p->slot->slot_no ?? '')) === $slotNo;
            });

            if ($conflict) {
                $holder = $conflict->student?->name ?? 'another participant';
                return ['error' => "Slot {$slotNo} is already assigned to {$holder}."];
            }

            Slot::updateOrCreate(
                ['participant_id' => $participant->id],
                [
                    'student_id' => $participant->student_id,
                    'slot_no' => $slotNo,
                ]
            );

            $autoAssignedLast = $this->autoAssignLastParticipant($event);
            $freshParticipants = $this->loadEventParticipants($event);
            $freshState = $this->buildEventSlotState($event, $freshParticipants);

            return [
                'assigned_slot' => $slotNo,
                'auto_assigned_last' => $autoAssignedLast,
                'available_slots' => $freshState['available_slots'],
                'all_slots' => $freshState['all_slots'],
                'participants' => $this->formatParticipantsPayload($freshParticipants),
            ];
        });

        if (!empty($result['error'])) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $result['error']], 422);
            }
            return back()->with('error', $result['error']);
        }

        $studentName = $participant->student?->name ?? 'Participant';
        $message = "Slot {$slotNo} assigned to {$studentName}.";
        if (!empty($result['auto_assigned_last'])) {
            $last = $result['auto_assigned_last'];
            $message .= " Last remaining slot {$last['slot_no']} was automatically assigned to {$last['student_name']}.";
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'assigned',
                'message' => $message,
                'assigned_slot' => $result['assigned_slot'],
                'auto_assigned_last' => $result['auto_assigned_last'],
                'available_slots' => $result['available_slots'],
                'all_slots' => $result['all_slots'],
                'participants' => $result['participants'],
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Clear a participant's assigned slot so the letter returns to the spinner pool.
     */
    public function clearSlot(Request $request, EventParticipant $participant)
    {
        $event = $participant->event;
        $this->authorizeCoordinatorEvent($event);

        Slot::where('participant_id', $participant->id)->delete();

        $freshParticipants = $this->loadEventParticipants($event);
        $freshState = $this->buildEventSlotState($event, $freshParticipants);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'cleared',
                'message' => 'Slot cleared successfully.',
                'available_slots' => $freshState['available_slots'],
                'all_slots' => $freshState['all_slots'],
                'participants' => $this->formatParticipantsPayload($freshParticipants),
            ]);
        }

        return back()->with('success', 'Slot cleared successfully.');
    }

    protected function getAssignedEvents()
    {
        $coordinator = Auth::user();

        return Event::whereExists(function ($query) use ($coordinator) {
            $query->select(DB::raw(1))
                ->from('coordinators')
                ->join('event_coordinators', 'coordinators.id', '=', 'event_coordinators.coordinator_id')
                ->whereColumn('events.id', 'event_coordinators.event_id')
                ->where('coordinators.user_id', $coordinator->id);
        })
        ->withCount('participants')
        ->orderBy('date', 'asc')
        ->get();
    }

    protected function authorizeCoordinatorEvent(Event $event): void
    {
        $isAssigned = $event->coordinators()
            ->where('coordinators.user_id', Auth::id())
            ->exists();

        if (!$isAssigned) {
            abort(403, 'You are not authorized to access this event.');
        }
    }

    protected function loadEventParticipants(Event $event)
    {
        return EventParticipant::with(['student.category', 'institution', 'slot'])
            ->where('event_id', $event->id)
            ->orderBy('id', 'asc')
            ->get();
    }

    protected function generateSlotLetters(int $count): array
    {
        $letters = [];
        for ($i = 0; $i < $count; $i++) {
            $n = $i;
            $label = '';
            while ($n >= 0) {
                $label = chr(65 + ($n % 26)) . $label;
                $n = intdiv($n, 26) - 1;
            }
            $letters[] = $label;
        }
        return $letters;
    }

    protected function buildEventSlotState(Event $event, $participants): array
    {
        $allSlots = $this->generateSlotLetters($participants->count());

        $takenSlots = $participants
            ->map(fn($p) => strtoupper(trim($p->slot?->slot_no ?? '')))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $availableSlots = array_values(array_diff($allSlots, $takenSlots));

        return [
            'all_slots' => $allSlots,
            'taken_slots' => $takenSlots,
            'available_slots' => $availableSlots,
        ];
    }

    /**
     * When only 1 unassigned participant and 1 remaining slot remain, assign it automatically.
     */
    protected function autoAssignLastParticipant(Event $event): ?array
    {
        $participants = EventParticipant::with(['student', 'slot'])
            ->where('event_id', $event->id)
            ->orderBy('id', 'asc')
            ->get();

        $slotState = $this->buildEventSlotState($event, $participants);
        $availableSlots = $slotState['available_slots'];

        $unassigned = $participants->filter(fn($p) => empty(trim($p->slot?->slot_no ?? '')));

        if ($unassigned->count() === 1 && count($availableSlots) === 1) {
            $lastParticipant = $unassigned->first();
            $lastSlot = $availableSlots[0];

            Slot::updateOrCreate(
                ['participant_id' => $lastParticipant->id],
                [
                    'student_id' => $lastParticipant->student_id,
                    'slot_no' => $lastSlot,
                ]
            );

            return [
                'participant_id' => $lastParticipant->id,
                'student_name' => $lastParticipant->student?->name ?? 'Participant',
                'chest_no' => $lastParticipant->student?->chest_no,
                'slot_no' => $lastSlot,
            ];
        }

        return null;
    }

    protected function formatParticipantsPayload($participants): array
    {
        return $participants->values()->map(function ($p, $index) {
            return [
                'index' => $index + 1,
                'participant_id' => $p->id,
                'student_id' => $p->student_id,
                'name' => $p->student?->name ?? '—',
                'chest_no' => $p->student?->chest_no ?? '—',
                'institution' => $p->institution?->name ?? '—',
                'section' => $p->student?->category?->name ?? '—',
                'status' => $p->status,
                'slot_no' => $p->slot?->slot_no ? strtoupper(trim($p->slot->slot_no)) : null,
            ];
        })->all();
    }

    protected function extractQrToken(string $qrInput): string
    {
        $trimmed = trim($qrInput);

        if (str_contains($trimmed, '/stage-pass/')) {
            $path = parse_url($trimmed, PHP_URL_PATH) ?: $trimmed;
            $parts = explode('/stage-pass/', $path);
            return trim(explode('/', end($parts))[0]);
        }

        return $trimmed;
    }
}
