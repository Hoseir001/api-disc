<?= $this->extend('admin/layout') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4">Dashboard</h1>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><?= $total_users ?></h5>
                <p class="card-text">Total Registered Users</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>