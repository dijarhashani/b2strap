<script type="text/javascript">var $ = window.jQuery;</script><script src="<?php echo get_template_directory_uri(); ?>/assets/js/b2strap.js?v=1691845065" type="text/javascript"></script>
<div style="display:none;" id="configurator-content"></div>
<script>
// Create a new XMLHttpRequest object
var xhr = new XMLHttpRequest();
// Define the URL of the configurator.html file on the other server
var url = "https://b2strap-test.adding.ch/configurator.php"; // Replace with the actual URL
// Configure the XMLHttpRequest object
xhr.open("GET", url, true);
xhr.onreadystatechange = function () {
if (xhr.readyState === 4 && xhr.status === 200) {
// Insert the fetched content into the configurator-content div
document.getElementById("configurator-content").innerHTML = xhr.responseText;
}
};
// Send the request
xhr.send();
</script>
<script>
var currentPageURL = window.location.href;
// Define the target link
var targetLink = "https://b2strap.webflow.io/product/configurator";
// Check if the current page's URL matches the target link
if (currentPageURL === targetLink) {
// Replace "elementId" with the actual ID of the element you want to hide
var elementToHide = document.querySelector('.w-nav');
var elementToHide2 = document.querySelector('.section_hero_product_dynamic');
var elementToHide3 = document.querySelector('.section_three_boxes_footer');
var elementToHide4 = document.querySelector('.footer');
elementToHide.style.display = "none";
elementToHide2.style.display = "none";
elementToHide3.style.display = "none";
elementToHide4.style.display = "none";
document.getElementById("configurator-content").style.display = "block";
}
</script>