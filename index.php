<?php require_once('./include/header.php') ?>
<?php require_once('./connection/connect.php')?>

<?php 
  // Fetch the data from Database
  $stmt = $pdo->prepare("select id, name, gender, price from weddings");
  $stmt->execute();
  $visitorData = $stmt->fetchAll(PDO::FETCH_ASSOC);
  if(!$visitorData) {
    echo "<p class='text-red-500 text-center'>Data cannot be fetch from Database</p>";
  }
?>

<section class="bg-gray-50 p-6 rounded-xl shadow-inner md:w-[800px] w-[500px] mx-auto">
  <div class="flex justify-between items-center mb-3">
    <h2 class="text-2xl font-semibold text-gray-700 mb-4">បញ្ជីអ្នកចូលរួម</h2>
    <a href="./addTicket.php"
    class="px-3 py-1 text-base bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors duration-200">បញ្ចូលទិន្នន័យថ្មី</a>
  </div>
  <table class="md:min-w-full w-[500px] bg-white rounded-lg shadow-md">
    <thead class="md:w-full w-[500px]">
      <tr class="bg-gray-200 text-gray-600 text-base leading-normal text-nowrap">
        <th class="py-3 px-6 text-left">លេខសម្គាល់</th>
        <th class="py-3 px-6 text-left">ឈ្មោះអ្នកចូលរួម</th>
        <th class="py-3 px-6 text-left">ភេទ</th>
        <th class="py-3 px-6 text-left">ចំនួនទឹកប្រាក់</th>
        <th class="py-3 px-6 text-center">លុបនិងធ្វើបច្ចុប្បន្នភាព</th>
      </tr>
    </thead>
    <tbody class="text-gray-600 text-base font-light md:w-full w-[500px]">
      <!-- Placeholder Data -->
      <?php foreach($visitorData as $data):?>
        <tr class="border-b border-gray-200 hover:bg-gray-100">
          <td class="py-3 px-6 text-left whitespace-nowrap">
            <span class="font-medium"><?php echo htmlspecialchars($data['id'])?></span>
          </td>
          <td class="py-3 px-6 text-left">
            <span><?php echo htmlspecialchars($data['name'])?></span>
          </td>
          <td class="py-3 px-6 text-left">
            <span><?php echo htmlspecialchars($data['gender'])?></span>
          </td>
          <td class="py-3 px-6 text-left">
            <span>$<?php echo htmlspecialchars($data['price'])?></span>
          </td>
          <td class="py-3 px-6 text-center">
            <div class="flex item-center justify-center space-x-2">
              <a href="./updateTicket.php?id=<?php echo htmlspecialchars($data['id'])?>" class="px-3 py-1 text-base bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-200">កែសម្រួល</a>
              <a href="./deleteTicket.php?id=<?php echo htmlspecialchars($data['id'])?>" class="px-3 py-1 text-base bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200" >លុប</a>
            </div>
          </td>
        </tr>
      <?php endforeach;?>
    </tbody>
  </table>
</section>
<?php 
  if(isset($_GET['success_send'])) {
    echo "<p class='text-green-500 my-2 text-center'>" . $_GET['success_send'] . "</p>";
  }
?>
<?php 
  if(isset($_GET['success_delete'])) {
    echo "<p class='text-green-500 my-2 text-center'>" . $_GET['success_delete'] . "</p>";
  }
?>
<?php require_once('./include/footer.php') ?>