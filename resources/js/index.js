import { 
  addEvent, 
  animated, 
  showLoader, 
  hideLoader, 
  dynamicStyling, 
  isNull,
  validateNumericInput,
  validateUpload,
  toast
} from "./function";

showLoader();
window.addEventListener('load', () => {
  hideLoader();
})

addEvent("body", "click", () => {
  if (!isNull(".notification")) {
    animated(".notification", {
      opacity: "0%",
      visibility: "hidden"
    }, {
      duration: 100,
      easing: "ease-in",
      fill: "forwards"
    })
  }
})

const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const links = document.querySelectorAll(".nav__link");
      links.forEach(link => {
        if(entry.target.getAttribute("id") === link.dataset.target){
          dynamicStyling(".nav__link", "active", "remove");
          link.classList.add("active");
        }
      })
    }
  })
}, { threshold: 0.75 })

window.addEventListener("scroll", () => {
  const header = document.querySelector(".header");
  if (header !== null) {
    scrollY > 130 ? header.classList.add("sticky") : header.classList.remove("sticky");
  }

  const sections = document.querySelectorAll(".homepage-section");
  if (sections.length) {
    sections.forEach(section => {
      observer.observe(section);
    })
  }
})

addEvent(".show-nav", "click", () => {
  animated(".nav__menu", {
    opacity: "100%",
    visibility: "visible"
  }, {
    duration: 200,
    easing: "ease-in",
    fill: "forwards"
  })
})

addEvent(".close-nav", "click", () => {
  animated(".nav__menu", {
    opacity: "0%",
    visibility: "hidden"
  }, {
    duration: 200,
    easing: "ease-in",
    fill: "forwards"
  })
})

addEvent(".show-password", "click", (e) => {
  const parent = e.target.parentElement;
  const input = parent.querySelector("input");

  if (input.type === "password") {
    input.type = "text";
    e.target.classList.remove("ri-eye-line");
    e.target.classList.add("ri-eye-off-line");
  } else{
    input.type = "password";
    e.target.classList.remove("ri-eye-off-line");
    e.target.classList.add("ri-eye-line");
  }
}, "all")

addEvent(".profile-upload", "click", () => {
  const input = document.querySelector(".profile-input");
  input.click();
})

addEvent(".profile-input", "change", ({ target }) => {
  const accepted = ["image/jpeg", "image/png", "image/svg+xml"];
  
  if(!accepted.includes(target.files[0].type)){
    toast("Invalid image extension", "error");
    return
  }

  const image = document.querySelector(".profile-photo");
  const fileReader = new FileReader();

  fileReader.onload = (e) => {
    image.src = e.target.result;
  }

  fileReader.readAsDataURL(target.files[0]);
})

addEvent(".filter-box", "click", ({ target }) => {
  dynamicStyling(".filter-box", "active", "remove");
  target.classList.add("active");
  search(target.dataset.id, "table");
}, "all")

addEvent(".show-notification", "click", (e) => {
  e.stopPropagation();
  animated(".notification", {
    opacity: "100%",
    visibility: "visible"
  }, {
    duration: 100,
    easing: "ease-in",
    fill: "forwards"
  })
})

addEvent(".notification", "click", (e) => {
  e.stopPropagation();
})

addEvent(".payment-method", "change", ({ target }) => {
  const referrence = document.querySelector(".referrence-number");
  target.value === "GCash" ? referrence.classList.remove("hidden") : referrence.classList.add("hidden"); 
})

addEvent(".package-type", "change", ({ target }) => {
  const tops = document.querySelector(".tops");
  const bottoms = document.querySelector(".bottoms");
  const bottomTypeCont = document.querySelector(".bottom-type-cont");

  if(target.value === "Pair"){
    tops.classList.remove("hidden");
    bottoms.classList.remove("hidden");
    bottomTypeCont.classList.remove("hidden");
  } else if(target.value === "Bottoms only") {
    bottoms.classList.remove("hidden");
    bottomTypeCont.classList.remove("hidden");
    tops.classList.add("hidden");
  } else if(target.value === "Tops only"){
    tops.classList.remove("hidden");
    bottomTypeCont.classList.add("hidden");
    bottoms.classList.add("hidden");
  } else{
    tops.classList.add("hidden");
    bottomTypeCont.classList.add("hidden");
    bottoms.classList.add("hidden");
  }
})

addEvent(".user-payment-method", "change", ({ target }) => {
  const gcashDetails = document.querySelector(".gcash-details");
  target.value === "GCash" ? gcashDetails.classList.remove("hidden") : gcashDetails.classList.add("hidden"); 
})

addEvent("#search-input", "keyup", ({ target }) => {
  search(target.value, "table");
})

addEvent(".edit-btn", "click", ({ target }) => {
  const form = document.querySelector(target.dataset.target);
  const disables = form.querySelectorAll("[disabled]");
  disables.forEach(disable => disable.removeAttribute("disabled"));
})

addEvent(".numeric-input", "keypress", (e) => {
  validateNumericInput(e);
}, "all")

addEvent('.upload-input', 'change', (e) => {
  validateUpload(e);
})

addEvent('.measure-input', 'blur', ({ target }) => {
  target.value = `${target.value}cm`;
}, 'all')

addEvent('#generate-btn', 'click', () => {
  const startDateInput = document.querySelector('#start-date-input');
  const endDateInput = document.querySelector('#end-date-input');

  if (startDateInput.value === '') {
    return toast('Select a start date', 'error');
  }

  const startDateValue = startDateInput.value;
  const endDateValue = endDateInput.value !== "" ? endDateInput.value : "";

  const url = `./report/${startDateValue}/${endDateValue}`;
  window.open(url, '_blank');
})