<?php
// includes/admin-footer.php
?>
</main>

<!-- ===== Custom Confirm Modal (Awesome) ===== -->
<div id="aeModal" class="ae-modal" aria-hidden="true">
  <div class="ae-modal-backdrop" data-ae-close></div>

  <div class="ae-modal-box" role="dialog" aria-modal="true" aria-labelledby="aeModalTitle">
    <div class="ae-modal-top">
      <div class="ae-modal-icon" id="aeModalIcon">⚡</div>

      <div style="min-width:0;">
        <div id="aeModalTitle" class="ae-modal-title">Confirm Action</div>
        <div id="aeModalDesc" class="ae-modal-desc">Are you sure you want to continue?</div>
      </div>

      <button class="ae-modal-x" type="button" data-ae-close aria-label="Close">✕</button>
    </div>

    <div class="ae-modal-actions">
      <button class="ae-btn ae-btn-ghost" type="button" data-ae-close>Cancel</button>
      <a id="aeModalGo" class="ae-btn ae-btn-primary" href="#">Yes, Continue</a>
    </div>
  </div>
</div>

<script>
(function(){
  const modal = document.getElementById('aeModal');
  const title = document.getElementById('aeModalTitle');
  const desc  = document.getElementById('aeModalDesc');
  const goBtn = document.getElementById('aeModalGo');
  const icon  = document.getElementById('aeModalIcon');

  function openModal({t, d, href, danger=false}){
    title.textContent = t || "Confirm Action";
    desc.textContent  = d || "Are you sure you want to continue?";
    goBtn.href = href || "#";

    // style button + icon
    goBtn.classList.toggle('ae-btn-danger', !!danger);
    goBtn.classList.toggle('ae-btn-primary', !danger);
    icon.textContent = danger ? "🗑️" : "✅";

    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    setTimeout(()=> goBtn.focus(), 10);
  }

  function closeModal(){
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
  }

  // Close handlers
  modal.addEventListener("click", (e)=>{
    if (e.target.matches("[data-ae-close]")) closeModal();
  });

  document.addEventListener("keydown", (e)=>{
    if (e.key === "Escape" && modal.getAttribute("aria-hidden")==="false") closeModal();
  });

  // Intercept clicks for any link with data-confirm
  document.addEventListener("click", (e)=>{
    const link = e.target.closest("a[data-confirm]");
    if (!link) return;

    e.preventDefault();
    openModal({
      t: link.getAttribute("data-title"),
      d: link.getAttribute("data-confirm"),
      href: link.href,
      danger: link.getAttribute("data-danger") === "1"
    });
  });
})();
</script>
<!-- ===== End Custom Confirm Modal ===== -->

<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-copy">
      © <?php echo date("Y"); ?> Atheek Enterprises Admin. All rights reserved.
    </div>
  </div>
</footer>

</body>
</html>