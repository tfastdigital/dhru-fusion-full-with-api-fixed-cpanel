    </div>
</div> <!-- End container -->

<footer class="ht-footer-top">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="ht-footer-heading">{$ht_ui.brand_name|default:'HALABTECH SERVER'}</h5>
                <p class="small text-muted mb-3">Automated GSM, IMEI, FRP, and Digital Server Solutions.</p>
                <div class="d-flex">
                    {if $ht_ui.telegram_url}<a href="{$ht_ui.telegram_url}" target="_blank" class="mr-3"><i class="fab fa-telegram fa-lg"></i></a>{/if}
                    {if $ht_ui.whatsapp_url}<a href="{$ht_ui.whatsapp_url}" target="_blank" class="mr-3"><i class="fab fa-whatsapp fa-lg"></i></a>{/if}
                    <a href="rss.php" class="mr-3"><i class="fas fa-rss fa-lg"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="ht-footer-heading">Useful Links</h5>
                <ul class="ht-footer-links">
                    <li><a href="testimonial.php">Testimonials</a></li>
                    <li><a href="contactus.php">Contact Us</a></li>
                    <li><a href="index.php?action=imei">IMEI Services</a></li>
                    <li><a href="index.php?action=server">Server Services</a></li>
                </ul>
            </div>
            {if $ht_ui.show_footer_newsletter}
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="ht-footer-heading">Subscribe</h5>
                <p class="small text-muted">Don't miss our future updates! Get Subscribed now!</p>
                <a href="contactus.php" class="btn btn-sm ht-btn-crimson">Newsletter</a>
            </div>
            {/if}
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="ht-footer-heading">Connect With Us</h5>
                <ul class="ht-footer-links">
                    {if $ht_ui.telegram_url}<li><a href="{$ht_ui.telegram_url}" target="_blank"><i class="fab fa-telegram-plane mr-1"></i> Telegram Support</a></li>{/if}
                    {if $ht_ui.support_email}<li><a href="mailto:{$ht_ui.support_email}"><i class="fas fa-envelope mr-1"></i> {$ht_ui.support_email}</a></li>{/if}
                </ul>
            </div>
        </div>
    </div>
</footer>

<div class="ht-footer-bottom">
    <div class="container d-flex flex-wrap align-items-center justify-content-between">
        <div>{$ht_ui.copyright_text}</div>
        {if $ht_ui.show_payment_badges}
        <div class="small text-muted">
            <span class="badge badge-secondary mr-1">VISA</span>
            <span class="badge badge-secondary mr-1">Mastercard</span>
            <span class="badge badge-secondary mr-1">PayPal</span>
            <span class="badge badge-secondary">Crypto</span>
        </div>
        {/if}
        <div>Powered by Dhru Fusion</div>
    </div>
</div>

{if $ht_ui.show_floating_help && $ht_ui.telegram_url}
<a href="{$ht_ui.telegram_url}" target="_blank" class="ht-float-help">
    <i class="fab fa-telegram-plane mr-1"></i> Need help? Message us
</a>
{/if}

{include file="templates/default/chunks/footer-modals.tpl"}

</body>
</html>
