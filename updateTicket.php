<?php 
require_once('./include/header.php');
require_once('./connection/connect.php'); 

  // Check if id is present.
  if(isset($_GET['id'])) {

    $id = $_GET['id'];

    try {
      $stmtData = $pdo->prepare('select name, gender, price from weddings where id=:id');
      $stmtData->execute([':id' => $id]);
      $receivedData = $stmtData->fetch(PDO::FETCH_ASSOC);

      if(!$receivedData) {
        echo "ទិន្នន័យមិនមាននៅក្ន​ងប្រព័ន្ធ❌";
      }
    } catch (PDOException $e) {
      die("Query failed:" . $e->getMessage());
    }

  }
?>

<section class="bg-gray-50 p-6 rounded-xl shadow-inner mb-8 md:w-[800px] w-[500px] mx-auto">
  <h2 class="text-2xl font-semibold text-gray-700 mb-4">កែប្រែទិន្នន័យ</h2>
  <form class="grid grid-cols-1 md:grid-cols-2 gap-4" method="POST" action="<?php $_SERVER['PHP_SELF'] ?>">
    <div>
      <label for="visitorUpdate" class="block md:text-base text-sm font-medium text-gray-700">ឈ្មោះអ្នកចូលរួម</label>
      <input type="text" id="visitorUpdate" name="visitorUpdate"  class="mt-2 py-1.5 px-2 block w-full rounded-md border-gray-300 bg-gray-200 focus:shadow-sm focus:outline-1 focus:outline-blue-500 transition-all duration-200" value=<?php echo htmlspecialchars($receivedData['name']) ?>>
    </div>
    <div>
      <label for="genderUpdate" class="block md:text-base text-sm font-medium text-gray-700">ភេទ</label>
      <select id="genderUpdate" name="genderUpdate"  class="mt-2 py-1.5 px-2 block w-full rounded-md border-gray-300 bg-gray-200 focus:shadow-sm focus:outline-1 focus:outline-blue-500 transition-all duration-200">
        <option value='Male' <?php echo ($receivedData['gender'] === 'Male') ? 'selected' : ''; ?>>ប្រុស</option>
        <option value='Female' <?php echo ($receivedData['gender'] === 'Female') ? 'selected' : ''; ?> >ស្រី</option>
      </select>
    </div>
    <div class="md:col-span-2">
      <label for="amountUpdate" class="block md:text-base text-sm font-medium text-gray-700">ចំនួនទឹកប្រាក់</label>
      <input type="number" id="amountUpdate" name="amountUpdate"  class="mt-2 py-1.5 px-2 block w-full rounded-md border-gray-300 bg-gray-200 focus:shadow-sm focus:outline-1 focus:outline-blue-500 transition-all duration-200" value=<?php echo htmlspecialchars($receivedData['price']) ?>>
    </div>
    <div class="md:col-span-2 flex justify-end space-x-3 mt-2">
      <button type="sumbit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
        កែប្រែទិន្នន័យ
      </button>
      <a href="./index.php" class="px-6 py-2 bg-gray-300 text-gray-800 font-medium rounded-lg shadow-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
        ត្រទ្បប់វិញ
      </a>
    </div>
  </form>
</section>
<?php 
  if($_SERVER['REQUEST_METHOD'] === "POST") {

    $name = $_POST['visitorUpdate'] ?? "";
    $gender = $_POST['genderUpdate'] ?? "";
    $price = $_POST['amountUpdate'] ?? "";

    if(empty($name) || empty($gender) || empty($price) || $price < 0) {
      $_SESSION['error_message'] = "<p class='text-red-500 text-center my-2'>សូមបំពេញប្រអប់អោយពេញលេញ😊</p>";
      echo $_SESSION['error_message'];
      return;
    }
    
    try {
      $stmtUpdate = $pdo->prepare("update weddings set name=:name, gender=:gender, price=:price where id=:id");
      $sendData = $stmtUpdate->execute([
        ':name' => $name,
        ':gender' => $gender,
        ':price' => $price,
        ':id' => $id
      ]);

      if(!$sendData){
        echo "<p class='text-red-500 text-center my-2'>ទិន្នន័យបញ្ចូលកែប្រែនិងបញ្ចូលមិនជោគជ័យ❌</p>";
      }else {
        header('Location: ./index.php?success_send=ទិន្នន័យបញ្ចូលកែប្រែជោគជ័យ✅');
      }
    } catch (PDOException $e) {
      die("Query failed:" . $e->getMessage());
    }
  }
?>
<?php require_once('./include/footer.php') ?>