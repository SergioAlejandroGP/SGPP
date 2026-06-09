<?php
// config/DB.php

class DB {
    private static ?mysqli $conexion = null;
    public static function conectar(): mysqli {
        if (self::$conexion === null) {
            $conn = new mysqli(
                $_ENV['DB_HOST'],
                $_ENV['DB_USER'],
                $_ENV['DB_PASSWORD'],
                $_ENV['DB_NAME'],
                (int) $_ENV['DB_PORT']
            );

            if ($conn->connect_error) {
                error_log("DB Error: " . $conn->connect_error);
                http_response_code(500);
                die(json_encode([
                    'success' => false,
                    'message' => 'Error de conexión. Contacta al administrador.'
                ]));
            }

            $conn->set_charset('utf8mb4');
            self::$conexion = $conn;
        }

        return self::$conexion;
    }

    // ─── Query base con prepared statement ───────────────────────────────
    // Úsala cuando necesites el stmt completo (INSERT, UPDATE, DELETE)
    //
    // Ejemplo:
    //   DB::query("UPDATE alumnos SET nombre=? WHERE id=?", "si", $nombre, $id);
    //
    public static function query(string $sql, string $tipos = '', mixed ...$params): mysqli_stmt {
        $conn = self::conectar();
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            error_log("Prepare failed: " . $conn->error . " | SQL: " . $sql);
            http_response_code(500);
            die(json_encode([
                'success' => false,
                'message' => 'Error interno del servidor.'
            ]));
        }

        if ($tipos !== '' && count($params) > 0) {
            $stmt->bind_param($tipos, ...$params);
        }

        $stmt->execute();
        return $stmt;
    }

    // ─── Devuelve todos los resultados como array ─────────────────────────
    // Ejemplo:
    //   $ofertas = DB::fetchAll("SELECT * FROM ofertas WHERE estatus=?", "i", 1);
    //   foreach ($ofertas as $oferta) { ... }
    //
    public static function fetchAll(string $sql, string $tipos = '', mixed ...$params): array {
        $stmt = self::query($sql, $tipos, ...$params);
        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // ─── Devuelve solo la primera fila ────────────────────────────────────
    // Ejemplo:
    //   $alumno = DB::fetchOne("SELECT * FROM alumnos WHERE id=?", "i", $id);
    //   if ($alumno) { echo $alumno['nombre']; }
    //
    public static function fetchOne(string $sql, string $tipos = '', mixed ...$params): ?array {
        $stmt = self::query($sql, $tipos, ...$params);
        $result = $stmt->get_result();
        return $result ? ($result->fetch_assoc() ?: null) : null;
    }

    // ─── INSERT — devuelve el ID del registro nuevo ───────────────────────
    // Ejemplo:
    //   $nuevo_id = DB::insert("INSERT INTO alumnos (nombre, correo) VALUES (?,?)", "ss", $nombre, $correo);
    //
    public static function insert(string $sql, string $tipos = '', mixed ...$params): int {
        self::query($sql, $tipos, ...$params);
        return self::conectar()->insert_id;
    }

    // ─── Verifica si existe al menos un registro ──────────────────────────
    // Ejemplo:
    //   if (DB::existe("SELECT id FROM alumnos WHERE correo=?", "s", $correo)) { ... }
    //
    public static function existe(string $sql, string $tipos = '', mixed ...$params): bool {
        $stmt = self::query($sql, $tipos, ...$params);
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }

    // ─── Transacciones ────────────────────────────────────────────────────
    public static function iniciarTransaccion(): void {
        self::conectar()->begin_transaction();
    }

    public static function confirmar(): void {
        self::conectar()->commit();
    }

    public static function revertir(): void {
        self::conectar()->rollback();
    }
}