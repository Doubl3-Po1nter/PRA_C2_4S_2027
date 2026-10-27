@props(['footerName', 'age', 'course'])

<footer>
    <div class="text-section">
        <p>Naam: {{ $footerName }}</p>
        <p>Leeftijd: {{ $age }}</p>
        <p>Opleiding: {{ $course }}</p>
    </div>
    <div class="placeholder">
        <p>Addres: 3828 Piermont Drive NE, Albuquerque, New Mexico 87111</p>
    </div>
    <div class="copyright-section">
        © {{ __('misc.copyright') }}
    </div>
</footer>


<!-- analytics code -->
<script type="text/javascript">
    var _gaq = _gaq || [];
    _gaq.push(['_setAccount', 'UA-30506707-1']);
    _gaq.push(['_trackPageview']);

    (function() {
        var ga = document.createElement('script');
        ga.type = 'text/javascript';
        ga.async = true;
        ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') +
            '.google-analytics.com/ga.js';
        var s = document.getElementsByTagName('script')[0];
        s.parentNode.insertBefore(ga, s);
    })();
</script>
<!-- Einde analytics code -->

<script language="Javascript" type="text/javascript">
    if (top.location != self.location) {
        top.location = self.location.href
    }
</script>
