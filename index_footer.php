<style>
    /* Footer Styles */
    .footer {
        background-color: #2c3e50;
        color: #ecf0f1;
        padding: 50px 0 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .footer-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 30px;
    }

    .footer-column {
        flex: 1;
        min-width: 250px;
        padding: 0 15px;
        margin-bottom: 30px;
    }

    .footer-heading {
        color: #3498db;
        font-size: 1.5rem;
        margin-bottom: 20px;
        font-weight: 600;
        position: relative;
        padding-bottom: 10px;
    }

    .footer-heading::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        height: 2px;
        width: 50px;
        background-color: #3498db;
    }

    /* Hours section */
    .hours-container {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .hours-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .hours-item i {
        color: #3498db;
        font-size: 1.2rem;
    }

    .hours-item p {
        margin: 0;
        line-height: 1.5;
    }

    /* Map section */
    .map-container {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    .map {
        display: block;
        border-radius: 8px;
    }

    /* Contact section */
    .contact-container {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .contact-item i {
        color: #3498db;
        font-size: 1.2rem;
        width: 20px;
    }

    .contact-item p {
        margin: 0;
        line-height: 1.5;
    }

    /* Footer divider */
    .footer-divider {
        height: 1px;
        background-color: rgba(236, 240, 241, 0.1);
        margin: 10px 0 20px;
    }

    /* Social links */
    .social-links {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .social-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.1);
        color: #ecf0f1;
        border-radius: 50%;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-icon:hover {
        background-color: #3498db;
        transform: translateY(-3px);
    }

    .social-icon i {
        font-size: 1.2rem;
    }

    /* Copyright */
    .copyright {
        text-align: center;
        padding-top: 20px;
        color: rgba(236, 240, 241, 0.6);
        font-size: 0.9rem;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .footer-row {
            flex-direction: column;
        }
        
        .footer-column {
            width: 100%;
            margin-bottom: 30px;
        }
    }
</style>
<div class="footer">
    <div class="footer-container">
        <div class="footer-row">
            <div class="footer-column">
                <h2 class="footer-heading">Opening Hours</h2>
                <div class="hours-container">
                    <div class="hours-item">
                        <i class="far fa-clock"></i>
                        <p>Monday to Friday - 9am to 9pm</p>
                    </div>
                    <div class="hours-item">
                        <i class="far fa-clock"></i>
                        <p>Saturday to Sunday - 8am to 11pm</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-column">
                <h2 class="footer-heading">Our Location</h2>
                <div class="map-container">
                    <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.1982328724916!2d96.16540911106969!3d16.81651911893214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ecb385037f11%3A0xa4ac4eaf23262155!2sBritish%20United%20College!5e0!3m2!1sen!2sth!4v1741765658642!5m2!1sen!2sth" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" aria-hidden="false"></iframe>
                </div>
            </div>
            
            <div class="footer-column">
                <h2 class="footer-heading">Get In Touch</h2>
                <div class="contact-container">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>S-25, Housing, Street U Chit Maung Rd, Yangon 11211, Myanmar (Burma)</p>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-paper-plane"></i>
                        <p>librarycontact@gmail.com</p>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <p>+660950944806</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>