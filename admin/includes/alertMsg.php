<div class="container">
    <!---Success Message--->
    <?php if (isset($msg)) { ?>
        <div class="alert alert-success" role="alert">
            <strong>Well done!</strong> <?php echo htmlentities($msg); ?>
        </div>
    <?php } ?>

    <!---Error Message--->
    <?php if (isset($error)) { ?>
        <div class="alert alert-danger" role="alert">
            <strong>Oh snap!</strong> <?php echo htmlentities($error); ?>
        </div>
    <?php } ?>

</div>