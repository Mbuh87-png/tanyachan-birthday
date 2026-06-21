# Implementation Plan: Tanyachan Birthday Website

## Overview

This implementation plan breaks down the Tanyachan Birthday Website into discrete coding steps for a Laravel 12 single-page application. The website features a cozy neko bedroom theme with six sections: Hero, Message, Favorites, Gallery, Surprise, and Footer. Each task builds incrementally toward a complete, functional birthday gift website for Indonesian VTuber Nekomura Tanyachan.

## Tasks

- [ ] 1. Initialize Laravel 12 project with Tailwind CSS and Vite
  - Create new Laravel 12 project structure
  - Install and configure Tailwind CSS with PostCSS
  - Configure Vite for asset bundling (CSS and JavaScript)
  - Set up tailwind.config.js with custom cozy theme colors: cozy-bg (#FFF8F2), cozy-primary (#E8D9C5), cozy-secondary (#6B4A3A), cozy-accent (#F2C66D), cozy-card (#FAFAFA), cozy-text (#3D2B24)
  - Configure vite.config.js to include resources/css/app.css and resources/js/app.js
  - Create basic directory structure: resources/views/layouts, resources/views/components, public/sounds, public/images/gallery, public/images/decorative
  - _Requirements: 9.1, 9.5, 9.7, 11.1, 11.2_

- [ ] 2. Create main layout and routing
  - [ ] 2.1 Create app.blade.php layout file
    - Set up HTML5 document structure with lang="id"
    - Add meta tags for charset, viewport, and responsive design
    - Add page title: "Selamat Ulang Tahun Tanya! 🐱"
    - Include @vite directives for CSS and JS
    - Add body with background color cozy-bg and text color cozy-text
    - Define @yield('content') section
    - _Requirements: 9.2, 1.1, 1.5_
  
  - [ ] 2.2 Create home.blade.php main page view
    - Extend app.blade.php layout
    - Set up single-page structure with six section containers
    - Add section IDs for smooth scrolling: hero-section, message-section, favorites-section, gallery-section, surprise-section, footer-section
    - Include all Blade components in correct order
    - _Requirements: 9.3, 10.1, 10.2_
  
  - [ ] 2.3 Configure routes in routes/web.php
    - Define GET route for homepage ('/') returning home.blade.php view
    - Ensure route uses standard Laravel routing pattern
    - _Requirements: 9.1_

- [ ] 3. Checkpoint - Verify project structure
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 4. Implement Hero Section component
  - [ ] 4.1 Create hero-section.blade.php Blade component
    - Create full viewport height section with flexbox centering
    - Add title: "Selamat Ulang Tahun, Nekomura Tanya! 🐱🤎" with large font size
    - Add subtitle: "Hadiah kecil penuh kasih dari Warga Nekonation"
    - Add "Buka Hadiahnya" call-to-action button with data-scroll-target="message-section"
    - Apply cozy background with decorative overlay
    - Add floating particles container for animation
    - Include warm lighting effect with CSS gradients
    - Style with rounded corners, soft shadows, and cozy color palette
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 1.2, 1.4_
  
  - [ ]* 4.2 Write unit tests for Hero Section rendering
    - Test that title and subtitle render correctly
    - Test that CTA button is present with correct data attribute
    - Test responsive layout at mobile, tablet, and desktop breakpoints
    - _Requirements: 2.1, 2.2, 2.4_

- [ ] 5. Implement Message Card component
  - [ ] 5.1 Create message-card.blade.php Blade component
    - Create card container with cozy-card background and rounded-2xl corners
    - Add shadow-lg for soft shadow effect
    - Display complete Indonesian birthday message text
    - Add glow effect using box-shadow with warm color
    - Include sparkle decorative elements as absolutely positioned SVGs or icons
    - Add data-animate attribute for scroll-triggered fade-in
    - Style text with appropriate font size and line height for readability
    - _Requirements: 3.1, 3.2, 3.4, 3.5, 1.4_
  
  - [ ]* 5.2 Write unit tests for Message Card rendering
    - Test that complete message text renders correctly
    - Test card styling classes are applied
    - Test data-animate attribute is present
    - _Requirements: 3.1, 3.2_

- [ ] 6. Implement Favorites Grid component
  - [ ] 6.1 Create favorites-grid.blade.php Blade component
    - Define array of 7 favorite items in component: "Tidur 24/7 💤", "Makan 🍞", "Tempat hangat & nyaman ☕", "Dengerin musik 🎧", "Main game 🎮", "Di rumah aja 🏠", "Warga Nekonation 🤎"
    - Create responsive grid layout: 1 column mobile, 2 columns tablet (md), 3 columns desktop (lg)
    - Render each favorite as a card with cozy-card background, rounded-xl corners, and padding
    - Add shadow and transition for hover lift effect
    - Apply gap-6 between grid items
    - _Requirements: 4.1, 4.2, 4.3, 4.5, 1.4_
  
  - [ ]* 6.2 Write unit tests for Favorites Grid rendering
    - Test that all 7 favorites render correctly
    - Test grid responsive classes are applied
    - Test hover effect classes are present
    - _Requirements: 4.1, 4.2_

- [ ] 7. Checkpoint - Test all static sections render
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 8. Implement Gallery component with modal
  - [ ] 8.1 Create gallery.blade.php Blade component
    - Define array of 6 placeholder image objects with id, src, and alt properties
    - Create responsive grid layout: 1 column mobile, 2 columns small (sm), 3 columns large (lg)
    - Render each image in card with rounded-lg corners and overflow hidden
    - Add data-gallery-item attribute with image src for click handling
    - Apply hover zoom effect with scale-105 transition
    - Add gap-4 between grid items
    - _Requirements: 5.1, 5.2, 5.3, 1.4_
  
  - [ ] 8.2 Create modal overlay structure in gallery component
    - Add hidden modal container with fixed position and full viewport coverage
    - Add semi-transparent dark overlay background
    - Add centered modal content container
    - Add close button with X icon in top-right corner
    - Add full-size image element with id="modal-image"
    - Add data-modal-id attribute for JavaScript targeting
    - Include ARIA attributes: role="dialog", aria-modal="true", aria-labelledby
    - _Requirements: 5.4, 5.5_
  
  - [ ]* 8.3 Write unit tests for Gallery rendering
    - Test that 6 image cards render
    - Test grid responsive classes are applied
    - Test modal structure is present
    - Test ARIA attributes are correct
    - _Requirements: 5.1, 5.2_

- [ ] 9. Implement Surprise Box component
  - [ ] 9.1 Create surprise-box.blade.php Blade component
    - Create centered section with flexbox
    - Add large gift box icon or SVG (closed state)
    - Add hidden reveal message container: "Makasih karena sudah hadir di dunia ini, Tanya 🤎"
    - Add sparkle effect containers (hidden initially)
    - Add data-surprise-box attribute for JavaScript targeting
    - Style with cozy colors and rounded corners
    - _Requirements: 6.1, 6.4, 1.4_
  
  - [ ]* 9.2 Write unit tests for Surprise Box rendering
    - Test that gift box element is present
    - Test reveal message is hidden initially
    - Test data-surprise-box attribute is present
    - _Requirements: 6.1, 6.4_

- [ ] 10. Implement Footer component
  - [ ] 10.1 Create footer.blade.php Blade component
    - Create footer element with py-8 padding
    - Use cozy-primary background color
    - Center-align text
    - Display attribution text: "Dibuat dengan penuh kasih oleh Warga Nekonation"
    - Apply muted text color and appropriate font size
    - _Requirements: 7.1, 7.2, 7.3, 1.4_
  
  - [ ]* 10.2 Write unit tests for Footer rendering
    - Test that attribution text renders correctly
    - Test footer styling classes are applied
    - _Requirements: 7.1, 7.2_

- [ ] 11. Checkpoint - Verify all components render
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 12. Implement Navigation System in JavaScript
  - [ ] 12.1 Create NavigationSystem class in resources/js/app.js
    - Define NavigationSystem class with scrollToSection method
    - Implement smooth scroll using element.scrollIntoView({ behavior: 'smooth' })
    - Add event listener for CTA button clicks to trigger scroll to message section
    - Handle case where target section doesn't exist gracefully
    - Export and initialize NavigationSystem on DOMContentLoaded
    - _Requirements: 2.5, 10.3_
  
  - [ ]* 12.2 Write unit tests for NavigationSystem
    - Test scrollToSection calls scrollIntoView with correct parameters
    - Test invalid section ID doesn't throw error
    - Test button click triggers scroll
    - _Requirements: 2.5, 10.3_

- [ ] 13. Implement Animation System in JavaScript
  - [ ] 13.1 Create AnimationSystem class in resources/js/app.js
    - Define AnimationSystem class with observeScrollAnimations method
    - Set up Intersection Observer to detect sections entering viewport
    - Apply fade-in animations to elements with data-animate attribute
    - Configure threshold (0.2) and rootMargin for optimal trigger timing
    - Use CSS classes for fade-in effect (opacity and transform transitions)
    - _Requirements: 3.3, 12.1, 12.2, 12.3_
  
  - [ ] 13.2 Implement gift box animation sequence
    - Create playGiftBoxAnimation method in AnimationSystem
    - Implement shake animation (0.2s)
    - Implement lid opening animation (0.5s) with transform rotate/translate
    - Trigger sparkle appearance with staggered timing (0.3s)
    - Fade in reveal message (0.5s) with scale effect
    - Use CSS keyframe animations and JavaScript class toggling
    - _Requirements: 6.2, 6.3, 6.4, 6.5_
  
  - [ ] 13.3 Wire gift box click handler
    - Add event listener to surprise box element
    - Call playGiftBoxAnimation on click
    - Prevent multiple triggers (add state check)
    - Export and initialize AnimationSystem on DOMContentLoaded
    - _Requirements: 6.2, 6.3_
  
  - [ ]* 13.4 Write unit tests for AnimationSystem
    - Test Intersection Observer is created with correct options
    - Test callback triggers animations for visible elements
    - Test playGiftBoxAnimation executes animation sequence
    - _Requirements: 12.1, 12.2, 6.2_

- [ ] 14. Implement Gallery Modal functionality in JavaScript
  - [ ] 14.1 Create GalleryModal class in resources/js/app.js
    - Define GalleryModal class with open and close methods
    - Implement open method to display modal, set image src, and add event listeners
    - Implement close method to hide modal and remove event listeners
    - Add trapFocus method to cycle focus within modal elements
    - Add handleEscape method to close modal on Escape key
    - Add click handlers for gallery items to open modal with correct image
    - Add click handler for overlay and close button to close modal
    - Export and initialize GalleryModal on DOMContentLoaded
    - _Requirements: 5.4, 5.5_
  
  - [ ]* 14.2 Write unit tests for GalleryModal
    - Test open method sets modal state and displays image
    - Test close method hides modal
    - Test Escape key triggers close
    - Test outside click triggers close
    - Test focus trap cycles through modal elements
    - _Requirements: 5.4, 5.5_

- [ ] 15. Checkpoint - Test all JavaScript interactions
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 16. Implement Easter Egg System in JavaScript
  - [ ] 16.1 Create EasterEggSystem class in resources/js/app.js
    - Define EasterEggSystem class with properties: targetSequence ['k','u','c','i','m'], keySequence [], lastTriggerTime 0, cooldownDuration 10000
    - Implement handleKeyPress method to track key sequence and detect "kucim"
    - Implement canTrigger method to check cooldown status
    - Add keydown event listener to document
    - Normalize keys to lowercase for comparison
    - Reset sequence if wrong key pressed or sequence exceeds 5 keys
    - _Requirements: 8.1, 8.7_
  
  - [ ] 16.2 Implement easter egg trigger animation
    - Create trigger method in EasterEggSystem
    - Load and play meow sound (handle errors silently)
    - Create cat sprite element and animate from right to left across screen (5s duration)
    - Create paw print elements that fade in sequentially then fade out
    - Display popup modal with message: "KUCIM TERDETEKSI! 🐱✨" and "Nyaaa~ Pasukan kucing Tanya datang!"
    - Auto-close popup after 3 seconds
    - Set lastTriggerTime to enforce cooldown
    - Remove cat sprite after animation completes
    - _Requirements: 8.2, 8.3, 8.4, 8.5, 8.6, 8.7_
  
  - [ ] 16.3 Add meow.mp3 sound file to public/sounds
    - Download or create meow sound effect
    - Place in public/sounds/meow.mp3
    - Ensure file size is reasonable (<100KB)
    - Test browser autoplay policies
    - _Requirements: 8.4_
  
  - [ ]* 16.4 Write unit tests for EasterEggSystem
    - Test handleKeyPress adds keys to sequence correctly
    - Test "kucim" sequence triggers easter egg
    - Test cooldown prevents immediate re-trigger
    - Test non-matching keys reset sequence
    - Test canTrigger checks lastTriggerTime correctly
    - Mock Date.now() for cooldown testing
    - _Requirements: 8.1, 8.7_

- [ ] 17. Add decorative assets and optimize
  - [ ] 17.1 Create and add decorative images
    - Create or source paw print SVG/PNG icons
    - Create or source plushie graphics
    - Create or source cat ear shape decorations
    - Create sparkle/star graphics for animations
    - Add floating particle graphics for hero section
    - Place all in public/images/decorative/
    - Optimize file sizes (<50KB each)
    - _Requirements: 1.2_
  
  - [ ] 17.2 Add placeholder gallery images
    - Add 6 placeholder images for gallery section
    - Name files: tanya-1.jpg through tanya-6.jpg
    - Place in public/images/gallery/
    - Ensure images are in landscape or square format
    - Compress images to <200KB each
    - Consider WebP format for better compression
    - Add alt text descriptions to gallery component
    - _Requirements: 5.1_
  
  - [ ]* 17.3 Write integration tests for asset loading
    - Test that decorative images load without 404 errors
    - Test that gallery images load correctly
    - Test that meow sound file exists
    - _Requirements: 1.2, 5.1, 8.4_

- [ ] 18. Implement responsive design and CSS refinements
  - [ ] 18.1 Add custom CSS animations in resources/css/app.css
    - Define @keyframes for floating particles animation
    - Define @keyframes for fade-in animation
    - Define @keyframes for gift box shake
    - Define @keyframes for gift box lid opening
    - Define @keyframes for sparkle appearance
    - Define @keyframes for cat running animation
    - Add @media (prefers-reduced-motion: reduce) rule to disable animations
    - _Requirements: 1.4, 12.3, 12.4_
  
  - [ ] 18.2 Add hover effects and transitions
    - Define transition classes for card hover lift effect
    - Define transition for gallery image zoom on hover
    - Add will-change hints for GPU acceleration on transform and opacity
    - Ensure all transitions use ease-out or ease-in-out timing
    - _Requirements: 4.4, 5.3, 1.4_
  
  - [ ] 18.3 Test and refine responsive breakpoints
    - Verify mobile layout (375px): 1 column grids, appropriate font sizes, touch-friendly button sizes
    - Verify tablet layout (768px): 2 column grids, larger hero text
    - Verify desktop layout (1440px): 3 column grids, full hero section
    - Ensure no horizontal scroll at any breakpoint
    - Test touch targets are minimum 44x44px
    - _Requirements: 1.5, 4.2, 5.1_
  
  - [ ]* 18.4 Write visual regression tests
    - Capture snapshots of Hero, Message, Favorites, Gallery, Surprise, Footer sections
    - Test at mobile (375px), tablet (768px), desktop (1440px) widths
    - Test hover states for cards and buttons
    - _Requirements: 1.5_

- [ ] 19. Checkpoint - Verify responsive design
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 20. Implement accessibility features
  - [ ] 20.1 Add ARIA attributes and semantic HTML
    - Add aria-label to gallery images and buttons
    - Add role="dialog" and aria-modal="true" to modal
    - Use semantic HTML5 elements: header, section, footer, button
    - Add sr-only class for screen-reader-only text where needed
    - Ensure heading hierarchy is correct (h1 for title, h2 for sections)
    - _Requirements: Design Accessibility section_
  
  - [ ] 20.2 Ensure keyboard accessibility
    - Verify all interactive elements are keyboard accessible
    - Add visible focus indicators for all focusable elements
    - Test modal Escape key handling
    - Test focus trap in modal
    - Ensure tab order is logical
    - _Requirements: Design Accessibility section_
  
  - [ ] 20.3 Verify color contrast
    - Test all text/background combinations meet WCAG AA (4.5:1 ratio)
    - Use browser DevTools or contrast checker
    - Adjust colors if needed while maintaining cozy aesthetic
    - _Requirements: 1.1, Design Accessibility section_
  
  - [ ]* 20.4 Write accessibility tests
    - Test all images have alt attributes
    - Test modal has correct ARIA attributes
    - Test focus trap works in modal
    - Test keyboard navigation through all sections
    - _Requirements: Design Accessibility section_

- [ ] 21. Optimize performance
  - [ ] 21.1 Optimize asset loading
    - Add loading="lazy" attribute to gallery images
    - Preload critical assets (hero background, main CSS)
    - Defer non-critical JavaScript (easter egg, animations)
    - Minify and compress images
    - _Requirements: Design Performance Optimization section_
  
  - [ ] 21.2 Optimize CSS and JavaScript bundles
    - Configure Tailwind to purge unused classes in production
    - Run npm run build for production Vite build
    - Verify bundle sizes are reasonable (CSS <50KB, JS <100KB)
    - Test page load performance with Lighthouse
    - _Requirements: Design Performance Optimization section_
  
  - [ ] 21.3 Add performance monitoring
    - Test First Contentful Paint (target <1.5s)
    - Test Total Blocking Time (target <300ms)
    - Run Lighthouse audit and aim for >90 score
    - Test on throttled mobile network (Fast 3G)
    - _Requirements: Design Performance Optimization section_
  
  - [ ]* 21.4 Write performance tests
    - Test that lazy loading is applied to gallery images
    - Test that Vite production build completes successfully
    - Test bundle sizes are within limits
    - _Requirements: Design Performance Optimization section_

- [ ] 22. Final integration and testing
  - [ ] 22.1 Complete end-to-end user flow test
    - Test complete visitor journey: hero → message → favorites → gallery → surprise → footer
    - Test smooth scroll navigation works
    - Test gallery modal opens and closes correctly
    - Test surprise box animation triggers correctly
    - Test easter egg triggers with "kucim" sequence
    - Test cooldown prevents immediate re-trigger
    - Verify all animations run smoothly at 60fps
    - _Requirements: All user story requirements_
  
  - [ ]* 22.2 Write integration tests for complete workflows
    - Test hero CTA button scrolls to message section
    - Test gallery image click opens modal
    - Test modal close on Escape and outside click
    - Test surprise box click plays animation
    - Test easter egg sequence triggers correctly
    - Test cooldown enforcement
    - _Requirements: 2.5, 5.4, 5.5, 6.2, 8.1, 8.7_
  
  - [ ] 22.3 Cross-browser compatibility testing
    - Test on Chrome (latest)
    - Test on Firefox (latest)
    - Test on Safari (latest)
    - Test on Edge (latest)
    - Test on mobile Safari (iOS 15+)
    - Test on Chrome Mobile (Android 10+)
    - Document any browser-specific issues and fixes
    - _Requirements: Design Manual Testing Checklist_

- [ ] 23. Create documentation and deployment instructions
  - [ ] 23.1 Create README.md with setup instructions
    - Document PHP and Node.js version requirements
    - List installation steps: composer install, npm install, npm run dev, php artisan serve
    - Explain how to add custom gallery images
    - Document environment variables if any
    - Include troubleshooting section
    - _Requirements: 11.1, 11.2, 11.3, 11.4, 11.5_
  
  - [ ] 23.2 Document deployment process
    - Explain production build steps: npm run build, php artisan optimize
    - List hosting requirements and recommendations
    - Document SSL certificate setup
    - Include domain configuration instructions
    - _Requirements: Design Deployment Considerations section_

- [ ] 24. Final checkpoint - Production readiness
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional testing tasks and can be skipped for faster MVP delivery
- Each task references specific requirements for traceability
- The implementation follows Laravel 12 best practices with Blade components
- All JavaScript is vanilla (no frameworks) for simplicity and performance
- Checkpoints ensure incremental validation and catch issues early
- Testing emphasizes integration tests and visual verification over property-based tests (not applicable for UI rendering)
- The cozy neko theme is maintained consistently throughout all components
- Accessibility is built in from the start, not added as an afterthought
- Performance optimization is part of the implementation, not a separate phase

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1"] },
    { "id": 1, "tasks": ["2.1", "2.2", "2.3"] },
    { "id": 2, "tasks": ["4.1", "5.1", "6.1"] },
    { "id": 3, "tasks": ["4.2", "5.2", "6.2", "8.1"] },
    { "id": 4, "tasks": ["8.2", "8.3", "9.1"] },
    { "id": 5, "tasks": ["9.2", "10.1"] },
    { "id": 6, "tasks": ["10.2", "12.1"] },
    { "id": 7, "tasks": ["12.2", "13.1"] },
    { "id": 8, "tasks": ["13.2", "13.3"] },
    { "id": 9, "tasks": ["13.4", "14.1"] },
    { "id": 10, "tasks": ["14.2", "16.1"] },
    { "id": 11, "tasks": ["16.2", "16.3"] },
    { "id": 12, "tasks": ["16.4", "17.1", "17.2"] },
    { "id": 13, "tasks": ["17.3", "18.1", "18.2", "18.3"] },
    { "id": 14, "tasks": ["18.4", "20.1", "20.2", "20.3"] },
    { "id": 15, "tasks": ["20.4", "21.1", "21.2", "21.3"] },
    { "id": 16, "tasks": ["21.4", "22.1"] },
    { "id": 17, "tasks": ["22.2", "22.3", "23.1", "23.2"] }
  ]
}
```
