<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',

            // Everything else nullable
            'category_id'       => 'nullable|exists:categories,id',
            'points_master_id'  => 'nullable|exists:points_masters,id',
            'stream_ids'        => 'nullable|array',
            'stream_ids.*'      => 'nullable|exists:streams,id',
            'event_mode'        => 'nullable|in:stage,non-stage',
            'description'       => 'nullable|string',
            'poster'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'date'              => 'nullable|date',
            'time'              => 'nullable',
            'max_participants'  => 'nullable|integer|min:1',
            'duration'          => 'nullable|string|max:255',
            'status'            => 'nullable|in:upcoming,completed,result_published,ongoing,cancelled',

            // Rules
            'rules'             => 'nullable|array',
            'rules.*'           => 'nullable|string|max:1000',

            // Judges
            'judge_ids'         => 'nullable|array',
            'judge_ids.*'       => 'nullable|exists:judges,id',

            // Coordinators
            'coordinator_ids'   => 'nullable|array',
            'coordinator_ids.*' => 'nullable|exists:coordinators,id',

            // Venues
            'venues'            => 'nullable|array',
            'venues.*.name'     => 'nullable|string|max:255',
            'venues.*.address'  => 'nullable|string|max:255',
            'venues.*.capacity' => 'nullable|integer|min:0',

            // Eligibilities
            'eligibilities'           => 'nullable|array',
            'eligibilities.*.type'    => 'nullable|string|max:255',
            'eligibilities.*.details' => 'nullable|string|max:500',
        ];
    }
}
