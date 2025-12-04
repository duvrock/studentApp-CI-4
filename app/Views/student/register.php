<?= $this->extend('layouts/default') ?>
<?= $this->section('content') ?>

<div class="container">
    <h2 class="my-4">Student Registration</h2>
    <br>
    <form action="<?= base_url('store') ?>" method="post">

        <div class="form-group mb-3">
            <label for="name">First Name</label>
            <input type="text" name="fname" class="form-control border-secondary" >
        </div>

        <div class="form-group mb-3">
            <label for="name">Last Name</label>
            <input type="text" name="lname" class="form-control border-secondary" >
        </div>

        <div class="form-group mb-3">
            <label for="name">Email</label>
            <input type="text" name="email" class="form-control border-secondary" >
        </div>

        <div class="form-group mb-3">
            <label for="name">Phone</label>
            <input type="text" name="phone" class="form-control border-secondary" >
        </div>

        <button type="submit" class="btn btn-primary">Register</button>

    </form>

    <?php if (isset($validation)): ?>
        <div class="alert alert-danger mt-3" role="alert">
            <?= $validation->listErrors() ?>
        </div>
    
</div>

<?= $this->endSection() ?>
