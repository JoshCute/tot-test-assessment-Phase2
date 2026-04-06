<?php
/**
 * Plugin Name: Token of Trust (Simulated)
 * Description: Simulates identity verification at checkout
 */

add_action('wp_footer', function () {
    if (is_checkout()) {
        ?>
        <div id="tot-modal" style="display:none; position:fixed; top:20%; left:50%; transform:translate(-50%, -20%); background:#fff; padding:20px; border:2px solid #000; z-index:9999;">
            <h2>Identity Verification Required</h2>
            <p>Please verify your identity before completing checkout.</p>
            <button onclick="document.getElementById('tot-modal').style.display='none'">Close</button>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(function() {
                    document.getElementById("tot-modal").style.display = "block";
                }, 1000);
            });
        </script>
        <?php
    }
});