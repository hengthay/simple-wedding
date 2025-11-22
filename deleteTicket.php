<?php 
require_once('./include/header.php');
require_once('./connection/connect.php'); ?>

<?php 
  // Retrived ID from url
  $id = isset($_GET['id']) ? $_GET['id'] : null;

  if($_SERVER['REQUEST_METHOD'] === "POST"  && isset($_POST['confirm_delete'])) {
    
    $stmtDelete = $pdo->prepare('delete from weddings where id=:id');

    $deleteUser = $stmtDelete->execute([':id' => $id]);

    if ($deleteUser) {
      // Redirect or show success message
      header('Location: ./index.php?success_delete=បានលុបទិន្នន័យជោគជ័យ។✅');
      exit;
    } else {
      echo "<p style='color: red; text-align: center;'>មិនអាចលុបទិន្នន័យបានទេ។❌</p>";
    }
  }
?>

  <section class="bg-gray-50 p-6 rounded-xl shadow-inner mb-8 md:w-[800px] w-[500px] mx-auto">
    <h2 class="text-2xl font-semibold text-gray-700 mb-4">លុបទិន្នន័យពីប្រព័ន្ធ</h2>
    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
      <div>
        <span>តើអ្នកចង់លុបព័តមាននៃ ID: <?= htmlspecialchars($id) ?> សម្គាល់អ្នកចូលរួមមែនទេ?</span>
      </div>
      <div class="my-3 space-x-2">
        <input type="submit" value="យល់ព្រមលុប" name="confirm_delete" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 cursor-pointer">
        <a href="./index.php" class="px-6 py-2 bg-gray-300 text-gray-800 font-medium rounded-lg shadow-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">ត្រទ្បប់ទៅវិញ</a>
      </div>
    </form>
  </section>

<?php require_once('./include/footer.php') ?>