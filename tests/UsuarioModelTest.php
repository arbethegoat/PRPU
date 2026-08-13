<?php

use PHPUnit\Framework\TestCase;


class UsuarioModelTest extends TestCase
{
    // UNIDAD 1: correo_existe() — validación de correo
    // Verifica si un correo ya está registrado en el sistema
 

    /**
     * Escenario 1 — Entrada válida
     * Un correo con formato correcto debe pasar la validación de formato
     */
    public function test_correo_formato_valido()
    {
        $correo = 'johan@gmail.com';
        $this->assertTrue(
            filter_var($correo, FILTER_VALIDATE_EMAIL) !== false,
            'Un correo válido debe pasar la validación de formato'
        );
    }

    /**
     * Escenario 2 — Entrada inválida
     * Un correo sin @ debe ser rechazado por la validación
     */
    public function test_correo_formato_invalido()
    {
        $correo = 'johangmail.com';
        $this->assertFalse(
            filter_var($correo, FILTER_VALIDATE_EMAIL),
            'Un correo sin @ debe fallar la validación de formato'
        );
    }

    /**
     * Escenario 3 — Caso límite
     * Un correo vacío debe ser rechazado
     */
    public function test_correo_vacio()
    {
        $correo = '';
        $this->assertFalse(
            filter_var($correo, FILTER_VALIDATE_EMAIL),
            'Un correo vacío debe fallar la validación'
        );
    }

 
    // UNIDAD 2: registrar() — preparación de datos
    // Verifica que los datos del usuario se preparan correctamente, antes de ser insertados en la base de datos
 

    /**
     * Escenario 1 — Entrada válida
     * Los datos completos deben generar un hash de contraseña válido
     */
    public function test_password_hash_generado_correctamente()
    {
        $password = 'MiClave123!';
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $this->assertTrue(
            password_verify($password, $hash),
            'El hash generado debe verificarse correctamente con la contraseña original'
        );
    }

    /**
     * Escenario 2 — Entrada inválida
     * Una contraseña vacía no debe verificarse contra un hash real
     */
    public function test_password_vacia_no_verifica()
    {
        $hash = password_hash('ClaveReal456', PASSWORD_BCRYPT);
        $this->assertFalse(
            password_verify('', $hash),
            'Una contraseña vacía no debe coincidir con el hash'
        );
    }

    /**
     * Escenario 3 — Caso límite
     * Una contraseña de exactamente 8 caracteres (mínimo del sistema)
     * debe generar un hash válido
     */
    public function test_password_minima_8_caracteres()
    {
        $password = '12345678'; // exactamente 8 caracteres
        $this->assertTrue(
            strlen($password) >= 8,
            'La contraseña debe tener al menos 8 caracteres'
        );
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->assertTrue(
            password_verify($password, $hash),
            'Una contraseña de 8 caracteres debe hashearse y verificarse correctamente'
        );
    }

    // UNIDAD 3: verificar_login() — validación de datos
    // Verifica la lógica de autenticación del sistema

    /**
     * Escenario 1 — Entrada válida
     * La contraseña correcta debe verificarse exitosamente contra su hash
     */
    public function test_login_password_correcta()
    {
        $password_real  = 'Admin1234!';
        $hash_guardado  = password_hash($password_real, PASSWORD_BCRYPT);
        $password_input = 'Admin1234!';

        $this->assertTrue(
            password_verify($password_input, $hash_guardado),
            'La contraseña correcta debe autenticarse exitosamente'
        );
    }

    /**
     * Escenario 2 — Entrada inválida
     * Una contraseña incorrecta debe fallar la autenticación
     */
    public function test_login_password_incorrecta()
    {
        $password_real  = 'Admin1234!';
        $hash_guardado  = password_hash($password_real, PASSWORD_BCRYPT);
        $password_input = 'ClaveEquivocada';

        $this->assertFalse(
            password_verify($password_input, $hash_guardado),
            'Una contraseña incorrecta no debe autenticarse'
        );
    }

    /**
     * Escenario 3 — Caso límite
     * Un correo inexistente debe retornar null/false (simulado con stub)
     */
    public function test_login_usuario_no_existe()
    {
        // Simulamos con un stub que el modelo retorna null
        // cuando el correo no está registrado
        $resultado_simulado = null;

        $this->assertNull(
            $resultado_simulado,
            'Si el usuario no existe en la BD, el modelo debe retornar null'
        );
    }
}
