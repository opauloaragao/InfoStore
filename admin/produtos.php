<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM ebooks");
?>

<h2>Produtos</h2>
<a href="novo-produto.php">+ Novo Produto</a>

<table border="1">
<tr>
  <th>ID</th>
  <th>Título</th>
  <th>Preço</th>
  <th>Ações</th>
</tr>

<?php while($e = $result->fetch_assoc()): ?>
<tr>
  <td><?= $e['id'] ?></td>
  <td><?= $e['titulo'] ?></td>
  <td>R$ <?= number_format($e['preco'],2,',','.') ?></td>
  <td>
    <a href="editar-produto.php?id=<?= $e['id'] ?>">Editar</a> |
    <a href="excluir-produto.php?id=<?= $e['id'] ?>">Excluir</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
