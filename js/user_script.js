let profile=document.querySelector('.header .flex .profile-detail');
document.querySelector('#user-btn').onclick = () => {
    profile.classList.toggle('active');
    searchForm.classList.remove('active');
};

let searchForm = document.querySelector('.header .flex .search-form');
document.querySelector('#search-btn').onclick = () => {
    searchForm.classList.toggle('active');
    profile.classList.remove('active');
};

let navbar = document.querySelector('.navbar');
document.querySelector('#menu-btn').onclick = () => {
    navbar.classList.toggle('active');
};

  // Initialize Swiper
  const swiper = new Swiper(".home-slide", {
    loop: true, // Enables continuous loop mode
    grabCursor: true, // Shows grabbing cursor
    spaceBetween: 20, // Space between slides

    autoplay: {
      delay: 3000, // Time between transitions (ms)
      disableOnInteraction: false, // Keep autoplay after user interaction
    },

    pagination: {
      el: ".swiper-pagination",
      clickable: true, // Allows clicking on pagination bullets
    },

    // Optional: responsive breakpoints (optional)
    breakpoints: {
      768: {
        spaceBetween: 30,
      },
    },
  });

  //Testimonial Script

  const btn= document.getElementsByClassName('btn1');
  const slide=document.getElementById('slide');

  btn[0].onclick = function() {
    slide.style.transform = 'translateX(0px)';
    for(var i=0;i<4;i++){
      btn[i].classList.remove('active');
    }
    this.classList.add('active');
  };

    btn[1].onclick = function() {
    slide.style.transform = 'translateX(-1100px)';
    for(var i=0;i<4;i++){
      btn[i].classList.remove('active');
    }
    this.classList.add('active');
  };

    btn[2].onclick = function() {
    slide.style.transform = 'translateX(-2100px)';
    for(var i=0;i<4;i++){
      btn[i].classList.remove('active');
    }
    this.classList.add('active');
  };

    btn[3].onclick = function() {
    slide.style.transform = 'translateX(-3200px)';
    for(var i=0;i<4;i++){
      btn[i].classList.remove('active');
    }
    this.classList.add('active');
  };


// Update SubTotal

  function updateSubtotal(input) {
    const price = parseFloat(input.dataset.price);
    const qty = parseInt(input.value) || 1;
    const subtotalId = input.dataset.subtotalId;

    // Update Subtotal
    const subtotalElement = document.getElementById(subtotalId);
    const newSubtotal = (price * qty);
    subtotalElement.textContent = newSubtotal;

    // Recalculate Grand Total
    let grandTotal = 0;
    document.querySelectorAll('.sub-total-value').forEach(sub => {
        grandTotal += parseFloat(sub.textContent);
    });

    // Update grand total text
    const grandTotalElement = document.getElementById('grand-total');
    if (grandTotalElement) {
        grandTotalElement.textContent = grandTotal + '/-';
    }
}

