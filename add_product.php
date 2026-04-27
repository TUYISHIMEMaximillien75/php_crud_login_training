<form action="form.php" method="POST" class="w-50 m-auto">
  <div class="form-row row">
    <div class="form-group col-md-6">
      <label for="inputEmail4">Name</label>
      <input type="text" class="form-control" name="name" id="inputEmail4" placeholder="Product name">
    </div>
    <div class="form-group col-md-6">
      <label for="inputPassword4">Price</label>
      <input type="text" class="form-control" name="price" id="inputPassword4" placeholder="Price">
    </div>
  </div>
  <div class="form-row row">
     <div class="form-group col-md-4">
      <label for="inputState">Category</label>
      <select id="inputState" name="category" class="form-control">
        <option selected>Choose...</option>
        <option value="Oil">Oil</option>
        <option value="Food">Food</option>
        <option value="shoes">shoes</option>
      </select>
    </div>
    <div class="form-group col-md-6">
      <label for="inputCity">Quantity</label>
      <input type="number" name="quantity" class="form-control" id="inputCity">
    </div>
   
    <div class="form-group col-md-2">
      <label for="inputZip">Unit</label>
      <input type="text" name="unit" class="form-control" id="inputZip">
    </div>
  </div>
  <button type="submit" name="add_product" class="btn btn-primary mt-3">Save</button>
</form>