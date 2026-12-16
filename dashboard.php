//dikerjakan manisha//
<div class="row mt-4">
  <div class="col-md-12">
    <div class="card shadow-sm border-0 border-start border-primary border-4">
      <div class="card-body">
        <h4 class="card-title">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h4>
        <p class="card-text">Anda login sebagai <b><?= htmlspecialchars($_SESSION['role']) ?></b>. Silakan pilih menu di samping.</p>
      </div>
    </div>
  </div>
</div>