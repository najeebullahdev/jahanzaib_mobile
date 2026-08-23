/**
 * Jahanzaib Mobile - Main JavaScript
 * Handles UI interactions, form validation, and dynamic content
 */

$(document).ready(function() {
    
    // ============================================================
    // NAVBAR SCROLL EFFECT
    // ============================================================
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('#mainNav').addClass('scrolled');
        } else {
            $('#mainNav').removeClass('scrolled');
        }
        
        // Back to top button
        if ($(this).scrollTop() > 300) {
            $('#backToTop').addClass('show');
        } else {
            $('#backToTop').removeClass('show');
        }
    });

    // Back to top click
    $('#backToTop').click(function(e) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: 0 }, 500);
    });

    // ============================================================
    // FADE-IN ANIMATION ON SCROLL
    // ============================================================
    function handleFadeIn() {
        $('.fade-in').each(function() {
            var elementTop = $(this).offset().top;
            var windowBottom = $(window).scrollTop() + $(window).height() * 0.85;
            if (elementTop < windowBottom) {
                $(this).addClass('visible');
            }
        });
    }
    
    handleFadeIn();
    $(window).on('scroll', handleFadeIn);

    // ============================================================
    // PRODUCT CATEGORY FILTER
    // ============================================================
    $('.filter-btn').click(function() {
        var filter = $(this).data('filter');
        
        // Update active button
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        // Filter products
        if (filter === 'all') {
            $('.product-item').fadeIn(300);
        } else {
            $('.product-item').each(function() {
                if ($(this).data('category') == filter) {
                    $(this).fadeIn(300);
                } else {
                    $(this).fadeOut(300);
                }
            });
        }
    });

    // ============================================================
    // PRODUCT SEARCH
    // ============================================================
    $('#productSearch').on('keyup', function() {
        var searchTerm = $(this).val().toLowerCase();
        $('.product-item').each(function() {
            var text = $(this).text().toLowerCase();
            if (text.indexOf(searchTerm) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // ============================================================
    // SERVICE FILTER
    // ============================================================
    $('.service-filter-btn').click(function() {
        var filter = $(this).data('filter');
        
        $('.service-filter-btn').removeClass('active');
        $(this).addClass('active');
        
        if (filter === 'all') {
            $('.service-item').fadeIn(300);
        } else {
            $('.service-item').each(function() {
                if ($(this).data('category') == filter) {
                    $(this).fadeIn(300);
                } else {
                    $(this).fadeOut(300);
                }
            });
        }
    });

    // ============================================================
    // DELETE CONFIRMATION
    // ============================================================
    $(document).on('click', '.btn-delete', function(e) {
        if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
            e.preventDefault();
        }
    });

    // ============================================================
    // IMAGE PREVIEW ON FILE SELECT
    // ============================================================
    $(document).on('change', '.image-upload', function() {
        var input = this;
        var preview = $(this).closest('form').find('.image-preview');
        
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.attr('src', e.target.result).show();
            };
            reader.readAsDataURL(input.files[0]);
        }
    });

    // ============================================================
    // CONTACT FORM VALIDATION
    // ============================================================
    $('#contactForm').on('submit', function(e) {
        var isValid = true;
        
        // Clear previous errors
        $(this).find('.form-control').removeClass('is-invalid');
        $(this).find('.invalid-feedback').remove();
        
        // Validate name
        var name = $('#contactName').val().trim();
        if (name.length < 2) {
            $('#contactName').addClass('is-invalid');
            $('#contactName').after('<div class="invalid-feedback">Please enter your name (min 2 characters).</div>');
            isValid = false;
        }
        
        // Validate email
        var email = $('#contactEmail').val().trim();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            $('#contactEmail').addClass('is-invalid');
            $('#contactEmail').after('<div class="invalid-feedback">Please enter a valid email address.</div>');
            isValid = false;
        }
        
        // Validate subject
        var subject = $('#contactSubject').val().trim();
        if (subject.length < 3) {
            $('#contactSubject').addClass('is-invalid');
            $('#contactSubject').after('<div class="invalid-feedback">Please enter a subject (min 3 characters).</div>');
            isValid = false;
        }
        
        // Validate message
        var message = $('#contactMessage').val().trim();
        if (message.length < 10) {
            $('#contactMessage').addClass('is-invalid');
            $('#contactMessage').after('<div class="invalid-feedback">Please enter your message (min 10 characters).</div>');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });

    // ============================================================
    // ADMIN SIDEBAR TOGGLE (MOBILE)
    // ============================================================
    $('#sidebarToggle').click(function() {
        $('.admin-sidebar').toggleClass('show');
    });

    // ============================================================
    // PASSWORD VISIBILITY TOGGLE
    // ============================================================
    $('#togglePassword').click(function() {
        var input = $('#adminPassword');
        var icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    // ============================================================
    // AUTO-DISMISS ALERTS
    // ============================================================
    setTimeout(function() {
        $('.alert').not('.alert-permanent').fadeOut(500);
    }, 5000);

    // ============================================================
    // GALLERY LIGHTBOX (simple version)
    // ============================================================
    $(document).on('click', '.gallery-item', function() {
        var imgSrc = $(this).find('img').attr('src');
        var title = $(this).find('.gallery-overlay h6').text();
        
        $('#galleryModal img').attr('src', imgSrc);
        $('#galleryModal .modal-title').text(title);
        var modal = new bootstrap.Modal(document.getElementById('galleryModal'));
        modal.show();
    });

    // ============================================================
    // COUNTER ANIMATION
    // ============================================================
    function animateCounter(element, target) {
        var current = 0;
        var increment = target / 50;
        var timer = setInterval(function() {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            $(element).text(Math.floor(current));
        }, 30);
    }

    // Trigger counter animation when visible
    var counterAnimated = false;
    $(window).on('scroll', function() {
        if (!counterAnimated && $('.stat-number').length > 0) {
            var elementTop = $('.stat-number').first().offset().top;
            var windowBottom = $(window).scrollTop() + $(window).height();
            
            if (elementTop < windowBottom) {
                counterAnimated = true;
                $('.stat-number').each(function() {
                    var target = parseInt($(this).data('target'));
                    if (target) {
                        animateCounter(this, target);
                    }
                });
            }
        }
    });

});
