<!-- Include Font Awesome for the custom icon -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<style>
  /* Hide the default Google Translate text */
  #google_translate_element .goog-te-gadget {
    color: transparent; /* Make text invisible */
    font-size: 0; /* Shrink the size */
  }

  /* Display a custom icon as a replacement */
  #google_translate_element .goog-te-gadget::before {
    content: '\f0ac'; /* Font Awesome globe icon */
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    font-size: 24px;
    color: #333;
    display: inline-block;
  }
</style>

<script type="text/javascript">
  function googleTranslateElementInit() {
    // Initialize the Google Translate widget
    new google.translate.TranslateElement(
      { pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE },
      'google_translate_element'
    );
  }
</script>

<!-- Google Translate JS -->
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- Google Translate Element -->
<div id="google_translate_element"></div>
