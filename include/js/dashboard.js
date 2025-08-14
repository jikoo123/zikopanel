// Dashboard Interactive Features
document.addEventListener('DOMContentLoaded', function() {
  // Initialize category pills functionality
  initCategoryPills();
  
  // Add hover effects to cards
  initCardHoverEffects();
  
  // Initialize any other interactive elements
  initOtherInteractions();
});

/**
 * Initialize category pills functionality
 */
function initCategoryPills() {
  // Get all category pills
  const pills = document.querySelectorAll('.category-pill');
  
  // Add click event to each pill
  pills.forEach(pill => {
    pill.addEventListener('click', function() {
      // Remove active class from all pills
      pills.forEach(p => p.classList.remove('active'));
      
      // Add active class to clicked pill
      this.classList.add('active');
      
      // Here you would typically filter content based on the selected category
      // For demonstration, we'll just show an alert
      const category = this.textContent.trim();
      console.log(`Category selected: ${category}`);
      
      // You could implement filtering logic here
      // filterContentByCategory(category);
    });
  });
}

/**
 * Add hover effects to cards
 */
function initCardHoverEffects() {
  const cards = document.querySelectorAll('.app-card');
  
  cards.forEach(card => {
    // Add subtle animation on hover
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-8px)';
      this.style.boxShadow = '0 12px 20px rgba(0,0,0,0.15)';
      
      // Animate the play icon
      const playIcon = this.querySelector('.play-icon');
      if (playIcon) {
        playIcon.style.transform = 'translate(-50%, -50%) scale(1.1)';
      }
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(-5px)';
      this.style.boxShadow = '0 8px 16px rgba(0,0,0,0.1)';
      
      // Reset the play icon
      const playIcon = this.querySelector('.play-icon');
      if (playIcon) {
        playIcon.style.transform = 'translate(-50%, -50%) scale(1)';
      }
    });
  });
}

/**
 * Initialize other interactive elements
 */
function initOtherInteractions() {
  // Add smooth scrolling to section links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      
      const targetId = this.getAttribute('href');
      const targetElement = document.querySelector(targetId);
      
      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop - 80, // Adjust for header height
          behavior: 'smooth'
        });
      }
    });
  });
  
  // Add animation to stats cards
  const statsCards = document.querySelectorAll('.stats-card');
  statsCards.forEach((card, index) => {
    // Add a slight delay to each card for a staggered animation effect
    setTimeout(() => {
      card.style.opacity = '1';
      card.style.transform = 'translateY(0)';
    }, index * 100);
  });
}

/**
 * Filter dashboard content by category (placeholder function)
 */
function filterContentByCategory(category) {
  // This would be implemented based on your specific requirements
  // For example, you might show/hide cards based on their categories
  const cards = document.querySelectorAll('.app-card');
  
  cards.forEach(card => {
    const cardCategory = card.querySelector('.card-category').textContent;
    
    if (category === 'Semua' || cardCategory.includes(category)) {
      card.style.display = 'block';
    } else {
      card.style.display = 'none';
    }
  });
}