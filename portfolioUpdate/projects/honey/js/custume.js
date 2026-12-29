const header = document.querySelector(".header");

// উইন্ডোতে স্ক্রোল ইভেন্ট লিসেনার যোগ করা হচ্ছে
window.addEventListener("scroll", () => {
  
  // window.scrollY দিয়ে বর্তমান স্ক্রোল পজিশন মাপা হয়
  if (window.scrollY > 695) {
    header.classList.add("white");
  } else {
    header.classList.remove("white");
  }
  
});


document.querySelector(".menu-area ul").addEventListener("click", function(){
  document.querySelector(".menu-area ul li i").classList.toggle('rotate-toggle');
});



document.querySelector(".menu-area ul").addEventListener("click", function(){
  document.querySelector(".drop-down").classList.toggle('display-toggle');
});








document.querySelector("button").addEventListener("click", function(){
  document.querySelector("button i").classList.toggle('rotate-toggle');
});

document.querySelector("#clickbtn1").addEventListener("click", function(){
  document.querySelector("#clickbtn1 i").classList.toggle('rotate-toggle');
});

document.querySelector("#clickbtn2").addEventListener("click", function(){
  document.querySelector("#clickbtn2 i").classList.toggle('rotate-toggle');
});

document.querySelector("#clickbtn3").addEventListener("click", function(){
  document.querySelector("#clickbtn3 i").classList.toggle('rotate-toggle');
});

document.querySelector("#clickbtn4").addEventListener("click", function(){
  document.querySelector("#clickbtn4 i").classList.toggle('rotate-toggle');
});



// accordion js


var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function () {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.display === "block") {
      panel.style.display = "none";
    } else {
      panel.style.display = "block";
    }
  });
}

// slick js
$('.responsive').slick({
  dots: true,
  speed: 300,
  prevArrow: '<span class="prevarrow"><i class="fa-solid fa-angle-left"></i></span>',
  nextArrow: '<span class="nextarrow"><i class="fa-solid fa-angle-right"></i></span>',
  autoplay: true,
  slidesToShow: 3,
  slidesToScroll: 1,
  responsive: [{
      breakpoint: 1200,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 3,
        infinite: true,
        dots: true
      }
    },
    {
      breakpoint: 767,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2
      }
    },
    {
      breakpoint: 576,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
  ]
});








const increment = document.getElementById("add");
const decrement = document.getElementById("sub");
const qtyBox  = document.getElementById("qtyBox");
const totalCount  = document.querySelector("#amount span");
const theSelect = document.getElementById("theSelect");
const deliveryfee = document.getElementById("deliveryfee");
const rate = document.getElementById('rate');
const total = document.querySelector('.total');

let count = 1;
increment.addEventListener('click', function(){
  if(count < 5){
    count++;
    qtyBox.value = count;
  }
  subTotal();
});

decrement.addEventListener('click', function(){
  if(count > 1){
    count--;
    qtyBox.value = count;
  }
  subTotal();
});

theSelect.addEventListener('change', function(){
  subTotal();
})

function subTotal(){
  const rateInput = 500;
  const constOption = theSelect.options[theSelect.selectedIndex];
  const optionValue = Number(
    constOption.value.replace(/[^\d]/g, "")
);
  deliveryfee.innerHTML = `৳ ${ optionValue}`;
  totalCount.innerHTML = `৳ ${(qtyBox.value * rateInput)}`;
  total.innerHTML = `৳ ${(optionValue) + (qtyBox.value * rateInput)}`;
}




document.querySelector("#delete").addEventListener("click", function(){
  document.querySelector(".icon").style.display = "none";
});













