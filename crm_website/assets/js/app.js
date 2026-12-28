// public_html/assets/js/app.js

document.addEventListener('DOMContentLoaded', function() {
    console.log("Astra App Public Scripts Loaded.");

    // ----------------------------------------------------------------
    // FEATURE: Smooth Scroll for Anchor Links (UX Enhancement)
    // ----------------------------------------------------------------
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetId && targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // ----------------------------------------------------------------
    // FEATURE: Dynamic Gallery Modal (Professional Media Viewer)
    // ----------------------------------------------------------------
    const mediaModal = document.getElementById('mediaModal');
    if (mediaModal) {
        mediaModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const fileUrl = button.getAttribute('data-file-url');
            const fileType = button.getAttribute('data-file-type');
            const caption = button.getAttribute('data-caption');
            const modalBody = mediaModal.querySelector('.modal-body');
            const modalCaption = document.getElementById('mediaCaption');
            
            modalCaption.textContent = caption;
            
            let mediaHtml = '';
            if (fileType === 'image') {
                mediaHtml = `<img src="${fileUrl}" class="img-fluid rounded" alt="${caption}" style="max-height: 85vh;">`;
            } else if (fileType === 'video') {
                mediaHtml = `<video controls autoplay loop class="img-fluid rounded" style="max-height: 85vh;">
                                <source src="${fileUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                             </video>`;
            }
            modalBody.innerHTML = mediaHtml;
        });
        
        // Stop media playback when modal is closed
        mediaModal.addEventListener('hide.bs.modal', function () {
            const video = mediaModal.querySelector('video');
            if (video) {
                video.pause();
                video.currentTime = 0;
            }
        });
    }

    // ----------------------------------------------------------------
    // FEATURE: Bootstrap Form Validation (Contact Form)
    // ----------------------------------------------------------------
    const forms = document.querySelectorAll('.needs-validation');

    Array.prototype.slice.call(forms)
      .forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }

          form.classList.add('was-validated');
        }, false);
      });
});