<?php
include('../config.php');

if (!empty($_GET["catid"])) {
        $id = $_GET['catid'];
        $query = mysqli_query($con, "SELECT * FROM subcategorys WHERE CategoryId=$id and Is_Active=1");
?>
        <option value='0'>Select Sub-category</option>
        <?php
        while ($row = mysqli_fetch_array($query)) {
        ?>
                <option value="<?php echo htmlentities($row['SubCategoryId']); ?>"><?php echo htmlentities($row['Subcategory']); ?></option>
<?php
        }
}
?>