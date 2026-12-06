<?php
require_once dirname(__DIR__).'/app/bootstrap.php';$requestPath=rtrim((string)(parse_url($_SERVER['REQUEST_URI']??'',PHP_URL_PATH)??''),'/');if(!current_user()||$requestPath===rtrim(BASE_URL,'/'))go('shop.php');
$pdo=db();$today=date('Y-m-d');
$s=$pdo->prepare('SELECT COUNT(*) c,COALESCE(SUM(total),0) total FROM sales WHERE DATE(created_at)=?');$s->execute([$today]);$sales=$s->fetch();
$products=(int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_active=1')->fetchColumn();
$low=(int)$pdo->query('SELECT COUNT(*) FROM products WHERE is_active=1 AND stock<=min_stock')->fetchColumn();
$purchase=$pdo->query('SELECT COALESCE(SUM(total),0) FROM purchases WHERE DATE(created_at)=CURDATE()')->fetchColumn();
$recent=$pdo->query('SELECT s.id,s.invoice_no,s.total,s.payment_method,s.created_at,u.full_name FROM sales s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC LIMIT 8')->fetchAll();
page_title('Dashboard');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="dashboard-hero">
  <div>
    <p class="eyebrow">RINGKASAN USAHA</p>
    <h1>Dashboard</h1>
    <p>Ringkasan operasional toko · <?=e(date('d M Y'))?></p>
  </div>
  <div class="hero-actions">
    <a class="btn btn-primary" href="<?=url('sale.php')?>">+ Catat penjualan</a>
    <a class="btn btn-soft" href="<?=url('purchase.php')?>">+ Catat kulakan</a>
  </div>
</section>
<div class="grid stats">
  <div class="glass stat metric-card"><span>Transaksi hari ini</span><strong><?=number_format((int)$sales['c'])?></strong><small>Jumlah transaksi tersimpan</small></div>
  <div class="glass stat metric-card"><span>Penjualan hari ini</span><strong><?=money($sales['total'])?></strong><small>Total transaksi penjualan</small></div>
  <div class="glass stat metric-card"><span>Barang aktif</span><strong><?=number_format($products)?></strong><small>Jenis barang terdaftar</small></div>
  <div class="glass stat metric-card"><span>Stok minimum</span><strong><?=number_format($low)?></strong><small>Barang dengan stok ≤ batas minimum</small></div>
</div>
<div class="grid two-col">
  <section class="glass card">
    <h2>Transaksi terbaru</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Nomor</th><th>Waktu</th><th>Total</th><th>Metode</th></tr></thead>
        <tbody>
          <?php if(!$recent): ?>
            <tr><td colspan="4" class="empty">Belum ada transaksi penjualan.</td></tr>
          <?php else: foreach($recent as $r): ?>
            <tr>
              <td><a href="<?=url('receipt.php?id='.$r['id'])?>"><?=e($r['invoice_no'])?></a></td>
              <td><?=e($r['created_at'])?></td>
              <td><?=money($r['total'])?></td>
              <td><?=e(strtoupper($r['payment_method']))?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>
  <section class="glass card">
    <h2>Pintasan operasional</h2>
    <p class="muted">Akses cepat untuk aktivitas harian dan pemantauan toko.</p>
    <div class="quick-links">
      <a class="quick-link" href="<?=url('sale.php')?>"><span>Catat penjualan</span><span aria-hidden="true">→</span></a>
      <a class="quick-link" href="<?=url('purchase.php')?>"><span>Catat kulakan</span><span aria-hidden="true">→</span></a>
      <a class="quick-link" href="<?=url('products.php')?>"><span>Kelola data barang</span><span aria-hidden="true">→</span></a>
      <a class="quick-link" href="<?=url('stock.php')?>"><span>Periksa persediaan</span><span aria-hidden="true">→</span></a>
    </div>
    <hr style="border:0;border-top:1px solid var(--border);margin:19px 0">
    <p class="note">Total pembelian hari ini: <strong><?=money($purchase)?></strong></p>
    <p class="note">Keuntungan kotor bukan keuntungan bersih. Lihat laporan untuk metode dan keterbatasan perhitungan.</p>
  </section>
</div>
<?php require dirname(__DIR__).'/app/views/footer.php';?>