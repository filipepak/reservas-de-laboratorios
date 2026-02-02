<?php

so_admin();

carregar("app/config/conexao.php");

if (isset($pdo)) {
  echo "PDO OK 🎉";
} else {
  echo "PDO NÃO EXISTE ❌";
}
