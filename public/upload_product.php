<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="assets/css/upload.css">
</head>
<body>

    <div class="admincontainer">

        <h2>Add New Product</h2>

        <form id="form" >
            
            <label>Product Name</label>
            <input id="productName" type="text" name="productName" required>

            <label>Description</label>
            <textarea name="description" rows="4"></textarea>

            <label>Price</label>
            <input type="number" name="price" required>

            <label>stock</label>
            <input type="number" name="stock" required>

            <label>item_left</label>
            <input type="number" name="itemLeft" required>

            <label>Category</label>
            <select name="category">
                <option value="">Select Category</option>
                <option>Electronics</option>
                <option>Clothing</option>
                <option>Accessories</option>
            </select>

            <label>Product Image</label>
            

            <button type="submit">Upload Product</button>
        </form>

    </div>

    <script>
        
        const form = document.querySelector('#form');
    
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            fetch ('/jumia/backend/upload.php', {
                method: "POST",
                body:formData
            })
           
        })


        const formData = new FormData(form)

       

    </script>
</body>
</html>