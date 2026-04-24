<style>
/* WIDGET CONTAINER */
.chat-widget-container {
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999;
    font-family: 'Inter', sans-serif;
    display: flex;
    flex-direction: column-reverse;
    align-items: flex-end;
    gap: 15px;
}

/* MAIN TOGGLE BUTTON */
.chat-toggle-btn {
    width: 60px;
    height: 60px;
    /* INDALO GRADIENT */
    background: linear-gradient(135deg, #AC868E 0%, #9D85A8 100%);
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 24px;
    cursor: pointer;
    /* PURPLE GLOW */
    box-shadow: 0 10px 25px rgba(157, 133, 168, 0.5);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-toggle-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 15px 35px rgba(157, 133, 168, 0.6);
}

.chat-toggle-btn i {
    transition: transform 0.3s ease;
}

/* LINKS LIST */
.chat-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: none;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}

/* INDIVIDUAL LINK (PILL STYLE) */
.chat-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 25px 12px 20px;
    background: white;
    color: #555;
    text-decoration: none;
    border-radius: 50px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    opacity: 0;
    transform: translateY(20px) scale(0.8);
    white-space: nowrap;
}

/* Hover Effects */
.chat-link:hover {
    transform: translateX(-5px);
    color: white;
    text-decoration: none;
}

/* Brand Colors on Hover */
.chat-link.whatsapp:hover {
    background: #25D366;
}

.chat-link.email:hover {
    background: #9D85A8;
}

/* Indalo Purple */
.chat-link.phone:hover {
    background: #AC868E;
}

/* Indalo Rose */

/* Icons */
.chat-link i {
    font-size: 1.2rem;
    width: 20px;
    text-align: center;
}

.chat-link.whatsapp i {
    color: #25D366;
}

.chat-link.email i {
    color: #9D85A8;
}

.chat-link.phone i {
    color: #AC868E;
}

.chat-link:hover i {
    color: white;
}

/* ANIMATION CLASSES */
.chat-list.show {
    display: flex;
}

.chat-list.show .chat-link {
    animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

/* Stagger animations */
.chat-list.show .chat-link:nth-child(3) {
    animation-delay: 0.05s;
}

.chat-list.show .chat-link:nth-child(2) {
    animation-delay: 0.1s;
}

.chat-list.show .chat-link:nth-child(1) {
    animation-delay: 0.15s;
}

@keyframes popIn {
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>

<div class="chat-widget-container">

    <button class="chat-toggle-btn" id="chatToggle" aria-label="Toggle Chat">
        <i class="fas fa-comment-dots"></i>
    </button>

    <div class="chat-list" id="chatList">

        <a href="<?= \yii\helpers\Url::to(['/site/contact-us']) ?>" class="chat-link email">
            <span>Send Message</span>
            <i class="fas fa-envelope"></i>
        </a>

        <a href="tel:0137418338" class="chat-link phone">
            <span>(013) 741 8338</span>
            <i class="fas fa-phone-alt"></i>
        </a>

        <a href="https://wa.me/27123456789" target="_blank" class="chat-link whatsapp">
            <span>WhatsApp Us</span>
            <i class="fab fa-whatsapp"></i>
        </a>

    </div>

</div>

<?php
$js = <<<JS
    $('#chatToggle').on('click', function() {
        var list = $('#chatList');
        var btn = $(this);
        var icon = btn.find('i');
        
        if (list.hasClass('show')) {
            // Close
            list.removeClass('show');
            // Rotate icon back
            icon.css('transform', 'rotate(0deg)');
            // Change icon back after short delay
            setTimeout(function(){ 
                icon.attr('class', 'fas fa-comment-dots');
            }, 200);
        } else {
            // Open
            list.addClass('show');
            // Change to X
            icon.attr('class', 'fas fa-times');
            // Rotate effect
            icon.css('transform', 'rotate(90deg)');
        }
    });
JS;
$this->registerJs($js);
?>