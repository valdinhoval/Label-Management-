    // Mobile-friendly nav (shows/hides) - lightweight
    (function(){
      // Simple form handling (no backend) — emit a friendly message
      const form = document.getElementById('contactForm');
      const status = document.getElementById('status');
      form.addEventListener('submit', function(e){
        e.preventDefault();
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        if(!name || !email){
          status.textContent = 'Veuillez renseigner votre nom et email.';
          return;
        }
        status.textContent = 'Merci — votre message a été enregistré (simulation).';
        form.reset();
        setTimeout(()=> status.textContent = '', 5000);
      });
    })();