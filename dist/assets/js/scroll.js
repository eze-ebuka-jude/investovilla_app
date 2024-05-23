window.onload = function (){
    if (window.location.hash === '#about') {
      goTo(window.location.hash);
    }
    if (window.location.hash === '#home') {
      goTo(window.location.hash);
    }
    if (window.location.hash === '#gallery') {
      goTo(window.location.hash);
    }
    function goTo(hash){
      $([document.documentElement, document.body]).animate({
        scrollTop: $(hash).offset().top
      }, 0);
    }
  }
  
  //show active sections on scroll
    let callback0 = (entries, observer) => {
      entries.forEach(entry => {
        if (entry.intersectionRatio > 0) { console.log('no1: '+entry.intersectionRatio);
          navLinks.forEach(navLink => {
              navLink.classList.remove('active');
          });
          navLinks[0].classList.add('active');
        }
      });
    };
    let callback1 = (entries, observer) => {
      entries.forEach(entry => { console.log('no2: '+entry.intersectionRatio);
        if (entry.intersectionRatio > 0) { //console.log('insider');
          navLinks.forEach(navLink => {
              navLink.classList.remove('active');
          });
          navLinks[1].classList.add('active');
        }
      });
    };
    let callback2 = (entries, observer) => {
      entries.forEach(entry => { console.log('no3: '+entry.intersectionRatio);
        // const intersectionRatio = entry.intersectionRatio;
        //const viewportHeight = window.innerHeight; //console.log(entry.intersectionRatio);
        if (entry.intersectionRatio > 0){ //intersectionRatio * viewportHeight >= viewportHeight / 2) { console.log('insider');
          navLinks.forEach(navLink => {
              navLink.classList.remove('active');
          });
          navLinks[2].classList.add('active');
        }
        

        // if (intersectionRatio * viewportHeight >= viewportHeight / 2) {
        //   navLink.classList.add('active');
        // } else {
        //   navLink.classList.remove('active');
        // }
      });
    }
    let observer0 = new IntersectionObserver(callback0, {
      threshold: 0
    });
    let observer1 = new IntersectionObserver(callback1, {
      threshold: 0
    });
    let observer2 = new IntersectionObserver(callback2, {
      threshold: 0
    });
    
    var navLinks = document.querySelectorAll('.mainm-nav li'), navSections = document.querySelectorAll('.mmain-wrapper > section');
    observer0.observe(navSections[0]);
    observer1.observe(navSections[1]);
    observer2.observe(document.querySelector('#gallermy')); // navSections[2]);