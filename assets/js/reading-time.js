/**
 * Post Reading Time & Progress Bar - Vanilla JS
 */

document.addEventListener('DOMContentLoaded', () => {
    const progressBar = document.getElementById('rtpb-progress-bar');
    if (!progressBar) return;

    // Use the main content area for more accurate progress calculation
    // fallback to whole document if entry-content isn't found
    const contentArea = document.querySelector('.entry-content') || 
                       document.querySelector('article') || 
                       document.body;

    const updateProgress = () => {
        const winScroll = window.scrollY || document.documentElement.scrollTop;
        
        // Calculate based on the content area specifically if possible
        const contentRect = contentArea.getBoundingClientRect();
        const contentTop = contentRect.top + winScroll;
        const contentHeight = contentArea.offsetHeight;
        
        // Window height
        const winHeight = window.innerHeight;
        
        // Start calculation when top of content is reached, end when bottom is reached
        let scrolled = 0;
        
        if (winScroll > contentTop) {
            const distance = winScroll - contentTop;
            const scrollableWidth = contentHeight - winHeight;
            
            scrolled = (distance / scrollableWidth) * 100;
        }

        // Clamp between 0 and 100
        scrolled = Math.max(0, Math.min(100, scrolled));
        
        progressBar.style.width = `${scrolled}%`;
    };

    window.addEventListener('scroll', updateProgress);
    window.addEventListener('resize', updateProgress);
    
    // Run once on load
    updateProgress();
});
