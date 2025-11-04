function windowLoad(){

    let current = 0;
    const slides = document.querySelectorAll(".review-slide");

    function showSlide(index) {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[index].classList.add("active");
    }

    document.querySelector(".next").onclick = () => {
    current = (current + 1) % slides.length;
    showSlide(current);
    };

    document.querySelector(".prev").onclick = () => {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
    };

    // Auto-slide every 5 seconds
    setInterval(() => {
    current = (current + 1) % slides.length;
    showSlide(current);
    }, 5000);
}

4
let currentIndex = 0;

function updateSlideShow() {
  const slides = document.querySelectorAll(".slide");
  const total = slides.length;

  // remove all previous classes
  slides.forEach(slide => {
    slide.classList.remove("left-slide", "active-slide", "right-slide");
  });

  // compute previous, current, next indices
  const leftIndex = (currentIndex - 1 + total) % total;
  const rightIndex = (currentIndex + 1) % total;

  // assign new classes
  slides[leftIndex].classList.add("left-slide");
  slides[currentIndex].classList.add("active-slide");
  slides[rightIndex].classList.add("right-slide");
  
  for (let i = 0; i < total; i++) {
    if (slides[i].classList.contains("left-slide") || slides[i].classList.contains("active-slide") || slides[i].classList.contains("right-slide")){
      slides[i].style.display = "block";
    } else {
      1000;
      slides[i].style.display = "none";
    }
  }
}

function startSlideShow() {
  updateSlideShow();
  setInterval(() => {
    const slides = document.querySelectorAll(".slide");
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlideShow();
  }, 3000);
}

window.addEventListener("load", startSlideShow);


// Select all hostel name elements
const hostelElements = document.querySelectorAll('.inner-words strong');

hostelElements.forEach(hostel => {
    // Add click event to parent div (or you can attach to <p> or <a>)
    hostel.parentElement.parentElement.addEventListener('click', function(e) {
       // e.preventDefault(); // prevent link navigation if needed

        const hostelName = hostel.textContent.trim(); // get hostel name text
        console.log('Selected hostel:', hostelName);

        // Fetch the image from PHP
        fetch('getHostelImage.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'hostelName=' + encodeURIComponent(hostelName)
        })
        .then(response => response.json())
        .then(data => {
            console.log(data); // check PHP response
            // Example: you can display the image somewhere
            document.getElementById('hostel-img').src = data.MainImage;
        })
        .catch(error => console.error('Error:', error));
    });
});


function book() {
  window.location.href = "./Location/MamaBelinda.html";
  const btn = document.getElementsByClassName('book-now-button')[0];
  btn.innerHTML="Booked";
  btn.classList.add("booked")
}

