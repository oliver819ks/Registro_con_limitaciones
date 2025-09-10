<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiantes</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex items-center justify-center min-h-screen">
        <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <h2 class="text-2xl font-bold text-center mb-6">Registro de Estudiantes</h2>

            <div class="mb-4 text-center">
                <?php if (isset($_GET['error'])): ?>
                    <p class="text-red-500 font-bold">
                        <?= htmlspecialchars($_GET['error']) ?> 
                        (<?= $_GET['count'] ?? 0 ?>/<?= $_GET['limit'] ?? 0 ?>)
                        <?php if (isset($_GET['wait'])): ?>
                            - Espera <span id="countdown"><?= (int)$_GET['wait'] ?></span> segundos
                        <?php endif; ?>
                    </p>
                <?php elseif (isset($_GET['success'])): ?>
                    <p class="text-green-600 font-bold">
                        <?= htmlspecialchars($_GET['success']) ?> 
                        (<?= $_GET['count'] ?? 0 ?>/<?= $_GET['limit'] ?? 0 ?>)
                    </p>
                <?php endif; ?>
            </div>

            <form action="register.php" method="POST">
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-medium mb-2">Nombre Completo</label>
                    <input type="text" id="name" name="name" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 font-medium mb-2">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
                <div class="mb-4">
                    <label for="age" class="block text-gray-700 font-medium mb-2">Edad</label>
                    <input type="number" id="age" name="age" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
                <div class="mb-6">
                    <label for="course" class="block text-gray-700 font-medium mb-2">Curso</label>
                    <select id="course" name="course" class="w-full px-4 py-2 border rounded-lg" required>
                        <option value="">Seleccione un curso</option>
                        <option value="matematicas">Matemáticas</option>
                        <option value="ciencias">Ciencias</option>
                        <option value="historia">Historia</option>
                    </select>
                </div>
                <button id="submitBtn" type="submit" class="w-full bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600">
                    Registrar
                </button>
            </form>
        </div>
    </div>

    <script>
        <?php if (isset($_GET['wait'])): ?>
            let timeLeft = <?= (int)$_GET['wait']; ?>;
            const btn = document.getElementById("submitBtn");
            btn.disabled = true;
            btn.classList.add("bg-gray-400", "cursor-not-allowed");

            const countdown = document.getElementById("countdown");
            const timer = setInterval(() => {
                timeLeft--;
                countdown.textContent = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    btn.disabled = false;
                    btn.classList.remove("bg-gray-400", "cursor-not-allowed");
                    btn.classList.add("bg-blue-500","hover:bg-blue-600");
                    countdown.textContent = "0";
                }
            }, 1000);
        <?php endif; ?>
    </script>
</body>
</html>
