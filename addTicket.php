<?php require_once('./include/header.php');
require_once('./connection/connect.php'); 
session_start();
?>

<section class="bg-gray-50 p-6 rounded-xl shadow-inner mb-8 md:w-[800px] w-[500px] mx-auto">
  <h2 class="text-2xl font-semibold text-gray-700 mb-4">បញ្ចូល/កែប្រែទិន្នន័យ</h2>
  <form class="grid grid-cols-1 md:grid-cols-2 gap-4" method="POST" action="<?php $_SERVER['PHP_SELF'] ?>">
    <div>
      <label for="visitor" class="block md:text-base text-sm font-medium text-gray-700">ឈ្មោះអ្នកចូលរួម</label>
      <input type="text" id="visitor" name="visitor"  class="mt-2 py-1.5 px-2 block w-full rounded-md border-gray-300 bg-gray-200 focus:shadow-sm focus:outline-1 focus:outline-blue-500 transition-all duration-200">
    </div>
    <div>
      <label for="gender" class="block md:text-base text-sm font-medium text-gray-700">ភេទ</label>
      <select id="gender" name="gender"  class="mt-2 py-1.5 px-2 block w-full rounded-md border-gray-300 bg-gray-200 focus:shadow-sm focus:outline-1 focus:outline-blue-500 transition-all duration-200">
        <option value="Male" selected>ប្រុស</option>
        <option value="Female" >ស្រី</option>
      </select>
    </div>
    <div class="md:col-span-2">
      <label for="amount" class="block md:text-base text-sm font-medium text-gray-700">ចំនួនទឹកប្រាក់</label>
      <input type="number" id="amount" name="amount" class="mt-2 py-1.5 px-2 block w-full rounded-md border-gray-300 bg-gray-200 focus:shadow-sm focus:outline-1 focus:outline-blue-500 transition-all duration-200">
    </div>
    <div class="md:col-span-2 flex justify-end space-x-3 mt-2">
      <button type="sumbit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
        បញ្ចូលទិន្នន័យ
      </button>
      <a href="./index.php" class="px-6 py-2 bg-gray-300 text-gray-800 font-medium rounded-lg shadow-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
        ត្រទ្បប់វិញ
      </a>
    </div>
  </form>
</section>
<?php 
 
  if($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST['visitor'] ?? "";
    $gender = $_POST['gender'] ?? "";
    $price = $_POST['amount'] ?? "";

    if(empty($name) || empty($gender) || empty($price) || $price < 0) {
      $_SESSION['error_message'] = "<p class='text-red-500 text-center my-2'>សូមបំពេញប្រអប់អោយពេញលេញ😊</p>";
      echo $_SESSION['error_message'];
      return;
    }

    try {

      $stmtSend = $pdo->prepare('insert into weddings(name, gender, price) values(:name, :gender, :price);');
      $isSuccess = $stmtSend->execute([':name' => $name, ':gender' => $gender, ':price' => $price]);
      if(!$isSuccess) {
        echo "Something went wrong";
      }else {
        echo "<p class='text-green-500 text-center my-2'>ការបញ្ចូលទិន្នន័យបានជោគជ័យ✅</p>";
      }

    } catch (PDOException $e) {
      die('Query failed' . $e->getMessage());
    }
    
  }
?>
<?php require_once('./include/footer.php') ?>