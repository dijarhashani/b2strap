<script type="text/javascript">var $ = window.jQuery;</script><script src="<?php echo get_template_directory_uri(); ?>/assets/js/b2strap.js?v=1691845065" type="text/javascript"></script>
<script>
$(document).ready(function() {
$('input[type="radio"][name="first-choice"]').change(function() {
var selectedColor = $(this).next('span').css('color');
$('.first_layer').css('color', selectedColor);
});
});
</script>