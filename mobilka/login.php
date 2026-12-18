<?php
    require_once 'db.php';
    session_start();

    if(isset($_SESSION['user_id'])) {
      header('Location: klient.php');
      exit;
    }
    $aktywna_zakladka = 'login';
    
    
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        if(isset($_POST['type']) && $_POST['type'] == 'register') {
            $aktywna_zakladka = 'register';
            if(isset($_POST['email']) && isset($_POST['password']) && isset($_POST['password2'])) {
              $email = $_POST['email'];
              $password = $_POST['password'];
              $password2 = $_POST['password2'];

              $okej = True;
              $register_info = '';
              if(mb_strlen($password) < 8) {
                $okej = False;
                $register_info = 'Hasło musi mieć minimum 8 znaków';
              }
              if($password != $password2) {
                $okej = False;
                $register_info = 'Hasła nie są takie same';
              }
              if($okej) {
                $stmt = $pdo->prepare('SELECT * FROM uzytkownicy WHERE email = :email');
                $stmt->execute(['email' => $email]);
                $if_user = $stmt->fetch(PDO::FETCH_ASSOC);
                if($if_user) {
                  $register_info = 'Ten email jest już w bazie';
                } else {
                  $hash_password = password_hash($password, PASSWORD_DEFAULT);
                  $insertStmt = $pdo->prepare('INSERT INTO uzytkownicy (email, haslo) VALUES (:email, :password)');
                  $insertStmt->execute([
                    'email' => $email,
                    'password' => $hash_password
                  ]);
                  $new_user_id = (string) $pdo->lastInsertId();
                  $chars = '0123456789';
                  $missing_length = max(0, 10 - strlen($new_user_id));
                  $random_part = '';

                  for ($i = 0; $i < $missing_length; $i++) {
                    $random_part .= $chars[random_int(0, strlen($chars) - 1)];
                  }

                  $user_code = $new_user_id . $random_part;

                  $updateStmt = $pdo->prepare('UPDATE uzytkownicy SET kod = :kod WHERE id = :id');
                  $updateStmt->execute([
                      'kod' => $user_code,
                      'id' => $new_user_id
                  ]);
                  $register_info = 'Rejestracja się powiodła, zaloguj się';
                  $aktywna_zakladka = 'login';
                }
              }

            }
        } else if (isset($_POST['type']) && $_POST['type'] == 'login') {
          if(isset($_POST['email']) && isset($_POST['password'])) {
            $aktywna_zakladka = 'login';
            $email = $_POST['email'];
            $password = $_POST['password'];


            $stmt = $pdo->prepare('SELECT id,haslo,kod FROM uzytkownicy WHERE email = :email');
            $stmt->execute(['email' => $email]);
            $if_user = $stmt->fetch(PDO::FETCH_ASSOC);

            if($if_user) {
              $password_hash = $if_user['haslo'];
              if(password_verify($password, $password_hash)) {
                $_SESSION['user_id'] = $if_user['id'];
                $_SESSION['user_email'] = $if_user['email'];
                $_SESSION['user_kod'] = $if_user['kod'];
                header('Location: klient.php');
                exit;
              } else {
                $register_info = 'Hasło nieprawidłowe';
              }
            } else {
              $register_info = 'Brak użytkownika z takim adresem email';
            }

          }
        }

}





?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logowanie i Rejestracja</title>
  <style>
    :root {
      --font: 'Roboto Condensed', sans-serif;
      --white: #fefeff;
      --blue: #072297;
      --grey: #9c9595;
    }

    
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: var(--font);
    }

 
    body {
      background-color: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    main {
      background-color: var(--white);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 380px;
    }

    nav {
      display: flex;
      margin-bottom: 24px;
      border-bottom: 2px solid #eee;
    }

    nav button {
      flex: 1;
      padding: 12px;
      border: none;
      background: none;
      font-size: 16px;
      font-weight: 600;
      color: #777;
      cursor: pointer;
      border-bottom: 2px solid transparent;
      margin-bottom: -2px;
      transition: all 0.2s;
    }

    nav button.active {
      color: var(--blue);
      border-bottom-color: var(--blue);
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

  
    input {
      width: 100%;
      padding: 12px 14px 12px 42px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      background-repeat: no-repeat;
      background-position: 12px center;
      background-size: 18px 18px;
      outline: none;
      transition: border-color 0.2s;
    }

    input:focus {
      border-color: var(--blue);
    }

  
    input[type="text"] {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>');
    }

    input[type="email"] {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>');
    }

    input[type="password"] {
      background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>');
    }
    form button {
      padding: 12px;
      background-color: var(--blue);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    form button:hover {
      background-color: var(--blue);
    }

    .info {
      padding: 5px;
      color: #444444;
      text-align: center;
      font-weight: 750;
    }
  </style>
</head>
<body>

  <main>

    <nav>
      <button id="loginTab" class="active" onclick="pokazFormularz('login')">Logowanie</button>
      <button id="registerTab" onclick="pokazFormularz('register')">Rejestracja</button>
    </nav>

    <form id="loginForm" action="" method="POST">
      <input type="hidden" name="type" value="login">
      <input type="email" placeholder="Adres e-mail" name="email">
      <input type="password" placeholder="Hasło" name="password">
      <button type="submit">Zaloguj się</button>
    </form>

    <form id="registerForm" style="display: none;" action="" method="POST">
      <input type="hidden" name="type" value="register">
      <input type="email" placeholder="Adres e-mail" name="email" value="<?= isset($email) && $aktywna_zakladka === 'register' ? htmlspecialchars($email) : '' ?>">
      <input id="haslo" type="password" placeholder="Hasło" name="password">
      <input id="powt" type="password" placeholder="Powtórz hasło" name="password2">
      <button type="submit">Zarejestruj się</button>
    </form>
    <div class="info">
    <?php
    if(!empty($register_info)) {
      echo $register_info;
    }
    ?>
    </div>
  </main>

  <script>
    function pokazFormularz(typ) {
      const loginForm = document.getElementById('loginForm');
      const registerForm = document.getElementById('registerForm');
      const loginTab = document.getElementById('loginTab');
      const registerTab = document.getElementById('registerTab');

      if (typ === 'login') {
        loginForm.style.display = 'flex';
        registerForm.style.display = 'none';
        loginTab.classList.add('active');
        registerTab.classList.remove('active');
      } else {
        loginForm.style.display = 'none';
        registerForm.style.display = 'flex';
        registerTab.classList.add('active');
        loginTab.classList.remove('active');
      }
    }

    pokazFormularz('<?= $aktywna_zakladka ?>');
  </script>


</body>
</html>