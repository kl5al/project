 src="https://unpkg.com/swiper/swiper-bundle.min.js"

  // Toggle menu button
  let navbar = document.querySelector('.header .navbar');

  document.querySelector('#menu-btn').onclick = () => {
    navbar.classList.toggle('active');
  }

  window.onscroll = () => {
    navbar.classList.remove('active');
  }

  // Toggle FAQ boxes
  document.querySelectorAll('.contact .row .faq .box h3').forEach(faqBox => {
    faqBox.onclick = () => {
      faqBox.parentElement.classList.toggle('active');
    }
  });

  // Home Slider
  var homeSwiper = new Swiper(".home-slider", {
    loop: true,
    grabCursor: true,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });

  // Gallery Slider
  var gallerySwiper = new Swiper(".gallery-slider", {
    loop: true,
    grabCursor: true,
    centeredSlides: true,
    slidesPerView: "auto",
    spaceBetween: 10,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });

  // Reviews Slider
  var reviewsSwiper = new Swiper(".reviews-slider", {
    loop: true,
    grabCursor: true,
    spaceBetween: 20,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 1,
      },
      768: {
        slidesPerView: 2,
      },
      1024: {
        slidesPerView: 3,
      }
    },
  });







    fetch('hotels.php')
      .then(response => response.json())
      .then(data => {
        const list = document.getElementById('hotel-list');
        data.forEach(hotel => {
          const item = document.createElement('div');
          item.innerHTML = `
            <h3>${hotel.name}</h3>
            <p>${hotel.city} - ${hotel.stars} stars - $${hotel.price}</p>
          `;
          list.appendChild(item);
        });
      });




      document.querySelector("#reservation-form").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("submit_reservation.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        if(data === "success"){
            alert("Reservation submitted successfully!");
        } else {
            alert("There was an error. Please try again.");
        }
    });
});
