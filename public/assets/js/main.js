// Initialize AOS
AOS.init({
    duration: 800,
    offset: 100,
    once: true,
    easing: 'ease-in-out'
});

// Countdown Timer
// Countdown Timer
// function updateCountdown() {
//     const eventDate = new Date('November 25, 2025 00:00:00').getTime();
//     const now = new Date().getTime();
//     const distance = eventDate - now;

//     // Check if countdown has ended
//     if (distance <= 0) {
//         // Hide countdown container
//         const countdownContainer = document.getElementById('countdown');
//         if (countdownContainer) {
//             countdownContainer.style.display = 'none';
//         }
//         // Stop the interval
//         clearInterval(countdownInterval);
//         return;
//     }

//     const days = Math.floor(distance / (1000 * 60 * 60 * 24));
//     const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
//     const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
//     const seconds = Math.floor((distance % (1000 * 60)) / 1000);

//     document.getElementById('days').innerText = days.toString().padStart(2, '0');
//     document.getElementById('hours').innerText = hours.toString().padStart(2, '0');
//     document.getElementById('minutes').innerText = minutes.toString().padStart(2, '0');
//     document.getElementById('seconds').innerText = seconds.toString().padStart(2, '0');
// }

// // Start interval
// const countdownInterval = setInterval(updateCountdown, 1000);
// updateCountdown();


// FAQ Toggle
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        const item = question.parentElement;
        item.classList.toggle('active');
    });
});


// Header Scroll Effect
window.addEventListener('scroll', () => {
    const header = document.querySelector('header');
    if (window.scrollY > 100) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// Smooth Scrolling for Navigation Links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
            
            // Close mobile menu if open
            navLinks.classList.remove('active');
        }
    });
});

// Events Auto-scroll Functionality
const eventsContainer = document.getElementById('eventsContainer');
const eventPrev = document.getElementById('eventPrev');
const eventNext = document.getElementById('eventNext');
const eventCards = document.querySelectorAll('.event-card');
const cardWidth = eventCards[0].offsetWidth + 20; // Width + gap

// Manual navigation
eventPrev.addEventListener('click', () => {
    eventsContainer.scrollBy({ left: -cardWidth, behavior: 'smooth' });
});

eventNext.addEventListener('click', () => {
    eventsContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
});

// Auto-scroll
let autoScrollInterval = setInterval(() => {
    // Check if we're at the end
    if (eventsContainer.scrollLeft + eventsContainer.offsetWidth >= eventsContainer.scrollWidth - 10) {
        // Scroll back to the beginning
        eventsContainer.scrollTo({ left: 0, behavior: 'smooth' });
    } else {
        // Scroll to the next card
        eventsContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
    }
}, 3000); // Scroll every 3 seconds

// Pause auto-scroll on hover
eventsContainer.addEventListener('mouseenter', () => {
    clearInterval(autoScrollInterval);
});

eventsContainer.addEventListener('mouseleave', () => {
    autoScrollInterval = setInterval(() => {
        if (eventsContainer.scrollLeft + eventsContainer.offsetWidth >= eventsContainer.scrollWidth - 10) {
            eventsContainer.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
            eventsContainer.scrollBy({ left: cardWidth, behavior: 'smooth' });
        }
    }, 3000);
});