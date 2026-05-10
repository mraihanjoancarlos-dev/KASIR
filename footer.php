  </div><!-- end page-content -->
</div><!-- end main-area -->

<script>
// Clock
function updateClock() {
  const now = new Date();
  const el = document.getElementById('clock');
  if (el) {
    el.textContent = now.toLocaleDateString('id-ID', {weekday:'short', day:'numeric', month:'short', year:'numeric'})
      + ' ' + now.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit', second:'2-digit'});
  }
}
updateClock();
setInterval(updateClock, 1000);

// Alert auto-hide
setTimeout(() => {
  document.querySelectorAll('.alert').forEach(el => {
    el.style.transition = 'opacity .4s';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 400);
  });
}, 4000);
</script>
</body>
</html>
