// Slideshow data for banner
const slides = [
    {
        image: 'images/dog.png',
        heading: "Let's Chase Fun!",
        subheading: "NEW DASH DOG WALK GEAR & TOYS",
        buttonText: "Explore More",
        logo: "DASH DOG"
    },
    {
        image: 'images/dog2.png',
        heading: "Play All Day!",
        subheading: "EXPLORE OUR NEW TOYS COLLECTION",
        buttonText: "Shop Now",
        logo: "TOY HAVEN"
    },
    {
        image: 'images/dog3.png',
        heading: "Walk in Style!",
        subheading: "PREMIUM WALK GEAR FOR YOUR PUP",
        buttonText: "Discover Gear",
        logo: "WALK PRO"
    }
];

// Search bar placeholder texts
const placeholders = [
    "Search for Dog Products",
    "Search for Cat Products"
];

// DOM elements
const banner = document.querySelector('.banner');
const bannerHeading = document.getElementById('banner-heading');
const bannerSubheading = document.getElementById('banner-subheading');
const bannerButton = document.getElementById('banner-button');
const bannerLogo = document.getElementById('banner-logo');
const placeholderText = document.querySelector('.placeholder-text');
const searchInput = document.querySelector('.search-bar input');
const dots = document.querySelectorAll('.dot');
let currentIndex = 0;
let placeholderIndex = 0;

// Function to update the banner
function updateBanner() {
    const slide = slides[currentIndex];

    // Add fade class for transition
    banner.classList.add('fade');

    // Update banner content after a short delay to allow fade effect
    setTimeout(() => {
        // Update background image
        banner.style.backgroundImage = `url('${slide.image}')`;

        // Update banner text and logo
        bannerHeading.textContent = slide.heading;
        bannerSubheading.textContent = slide.subheading;
        bannerButton.textContent = slide.buttonText;
        bannerLogo.textContent = slide.logo;

        banner.classList.remove('fade');
    }, 500); // Delay matches half the transition duration for smooth effect

    // Update active dot
    dots.forEach((dot, index) => {
        dot.classList.toggle('active', index === currentIndex);
    });

    // Move to the next slide
    currentIndex = (currentIndex + 1) % slides.length;
}

// Function to update search bar placeholder with typing effect
function updatePlaceholder() {
    // Only update placeholder if input is empty and not focused
    if (!searchInput.value && document.activeElement !== searchInput) {
        placeholderText.style.animation = 'none';
        placeholderText.offsetHeight; // Trigger reflow
        placeholderText.textContent = placeholders[placeholderIndex];
        placeholderText.style.animation = 'typing 1.5s steps(30, end) forwards, cursor 0.5s step-end infinite';
        placeholderIndex = (placeholderIndex + 1) % placeholders.length;
    }
}

// Handle input focus and input events to hide placeholder when typing
searchInput.addEventListener('input', () => {
    if (searchInput.value) {
        placeholderText.style.display = 'none';
    } else if (document.activeElement !== searchInput) {
        placeholderText.style.display = 'block';
        updatePlaceholder();
    }
});

searchInput.addEventListener('focus', () => {
    placeholderText.style.display = 'none';
});

searchInput.addEventListener('blur', () => {
    if (!searchInput.value) {
        placeholderText.style.display = 'block';
        updatePlaceholder();
    }
});

// Initial slide
const initialSlide = slides[currentIndex];
banner.style.backgroundImage = `url('${initialSlide.image}')`;
bannerHeading.textContent = initialSlide.heading;
bannerSubheading.textContent = initialSlide.subheading;
bannerButton.textContent = initialSlide.buttonText;
bannerLogo.textContent = initialSlide.logo;
currentIndex++;

// Initial placeholder
placeholderText.textContent = placeholders[placeholderIndex];
placeholderText.style.animation = 'typing 3s steps(30, end) forwards, cursor 0.5s step-end infinite';
placeholderIndex++;

// Change banner slide every 3 seconds
setInterval(updateBanner, 3000);

// Change placeholder text every 3 seconds, but only if input is empty and not focused
setInterval(() => {
    if (!searchInput.value && document.activeElement !== searchInput) {
        updatePlaceholder();
    }
}, 4000);

// Manual dot click interaction for banner
dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        currentIndex = index;
        updateBanner();
    });
});