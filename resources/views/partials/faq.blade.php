<!-- FAQ Section -->
<section class="section faq" id="faq">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to common questions about Talents Meet 2025.</p>
        </div>

        <div class="faq-container">
            @forelse($faqs as $faq)
                <div class="faq-item" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="faq-question" onclick="this.nextElementSibling.classList.toggle('active'); this.querySelector('i').classList.toggle('rotate');">
                        <span>{{ $faq->question }}</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>{{ $faq->answer }}</p>
                    </div>
                </div>
            @empty
                <p>No FAQs added yet. Please check back later.</p>
            @endforelse
        </div>
    </div>
</section>