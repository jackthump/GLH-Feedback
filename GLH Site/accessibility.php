<?php
// Accessibility page with controls for inverted and high-contrast color modes.
include 'templates/header.php';
?>

<h1 class="account-title">Accessibility</h1>

<div class="dashboard-content" style="padding: 20px; max-width: 1000px; margin: 40px auto;">
    <p>This site is built with simple readable text sizing and strong colour contrast for better reading and ease of use.</p>
    <p>We use keyboard friendly navigation and consistent layout so users can move through pages predictably.</p>
    <p>Interactive controls have clear labels and large tap targets to support wide accessibility needs.</p>
    <div style="margin-top: 20px; display: flex; gap: 10px; align-items: center;">
        <button id="invertColorsBtn" style="font-size: 16px; padding: 10px 18px; background-color: #648959; color: #000; border: none; border-radius: 8px; cursor: pointer;">Toggle inverted colours</button>
        <button id="highContrastBtn" style="font-size: 16px; padding: 10px 18px; background-color: #2c3e50; color: #fff; border: none; border-radius: 8px; cursor: pointer;">Toggle high contrast</button>
    </div>

    <p style="margin-top: 24px;">Turning on inverted colours helps users with light sensitivity and visual comfort by reversing colours in page elements.</p>
    <p>The high contrast mode forces a very clear dark/light palette for maximum readability.</p>
</div>

<script>
    function setColorMode(mode) {
        document.body.classList.remove('inverted-colors', 'high-contrast');
        if (mode) {
            if (mode === 'inverted') {
                document.body.classList.add('inverted-colors');
            } else if (mode === 'high-contrast') {
                document.body.classList.add('high-contrast');
            }
        }
        localStorage.setItem('colorMode', mode || '');
    }

    var invertBtn = document.getElementById('invertColorsBtn');
    var contrastBtn = document.getElementById('highContrastBtn');

    invertBtn.addEventListener('click', function() {
        var active = document.body.classList.contains('inverted-colors');
        setColorMode(active ? '' : 'inverted');
    });

    contrastBtn.addEventListener('click', function() {
        var active = document.body.classList.contains('high-contrast');
        setColorMode(active ? '' : 'high-contrast');
    });
</script>

<?php
include 'templates/footer.php';
?>