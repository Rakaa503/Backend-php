<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use PDO;
use Throwable;

final class ProductController
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function index(): void
    {
        $statement = $this->db->query("
            SELECT
                i.id,
                i.category_id,
                c.name AS category_name,
                i.item_code,
                i.name,
                i.description,
                i.price,
                i.image_path,
                i.quantity,
                i.minimum_stock,
                i.location,
                i.condition_status,
                i.is_available,
                i.created_at,
                i.updated_at
            FROM items i
            LEFT JOIN categories c ON c.id = i.category_id
            ORDER BY i.created_at DESC, i.id DESC
        ");

        Response::json([
            'success' => true,
            'data' => $statement->fetchAll(PDO::FETCH_ASSOC),
        ]);
    }

    public function store(): void
    {
        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            Response::json([
                'success' => false,
                'message' => 'Body JSON tidak valid.',
            ], 400);
            return;
        }

        $itemCode = trim((string) ($input['item_code'] ?? ''));
        $name = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $price = $input['price'] ?? null;
        $quantity = $input['quantity'] ?? 0;
        $minimumStock = $input['minimum_stock'] ?? 0;
        $categoryId = $input['category_id'] ?? null;
        $location = trim((string) ($input['location'] ?? ''));
        $condition = $input['condition_status'] ?? 'baik';
        $isAvailable = $input['is_available'] ?? true;

        if ($itemCode === '' || strlen($itemCode) > 50) {
            Response::json([
                'success' => false,
                'message' => 'Kode produk wajib diisi (maksimal 50 karakter).',
            ], 422);
            return;
        }

        if ($name === '' || mb_strlen($name) > 150) {
            Response::json([
                'success' => false,
                'message' => 'Nama produk wajib diisi (maksimal 150 karakter).',
            ], 422);
            return;
        }

        if (!is_numeric($price) || (float) $price < 0) {
            Response::json([
                'success' => false,
                'message' => 'Harga produk tidak valid.',
            ], 422);
            return;
        }

        foreach (['quantity' => $quantity, 'minimum_stock' => $minimumStock] as $field => $value) {
            if (
                filter_var($value, FILTER_VALIDATE_INT) === false
                || (int) $value < 0
            ) {
                Response::json([
                    'success' => false,
                    'message' => "Field {$field} harus berupa bilangan bulat non-negatif.",
                ], 422);
                return;
            }
        }

        if (
            $categoryId !== null
            && (
                filter_var($categoryId, FILTER_VALIDATE_INT) === false
                || (int) $categoryId < 1
            )
        ) {
            Response::json([
                'success' => false,
                'message' => 'Kategori tidak valid.',
            ], 422);
            return;
        }

        if (!in_array($condition, ['baik', 'rusak_ringan', 'rusak_berat'], true)) {
            Response::json([
                'success' => false,
                'message' => 'Kondisi produk tidak valid.',
            ], 422);
            return;
        }

        try {
            $statement = $this->db->prepare("
                INSERT INTO items (
                    category_id,
                    item_code,
                    name,
                    description,
                    price,
                    image_path,
                    quantity,
                    minimum_stock,
                    location,
                    condition_status,
                    is_available
                ) VALUES (
                    :category_id,
                    :item_code,
                    :name,
                    :description,
                    :price,
                    NULL,
                    :quantity,
                    :minimum_stock,
                    :location,
                    :condition_status,
                    :is_available
                )
            ");

            $statement->execute([
                'category_id' => $categoryId === null ? null : (int) $categoryId,
                'item_code' => $itemCode,
                'name' => $name,
                'description' => $description !== '' ? $description : null,
                'price' => number_format((float) $price, 2, '.', ''),
                'quantity' => (int) $quantity,
                'minimum_stock' => (int) $minimumStock,
                'location' => $location !== '' ? $location : null,
                'condition_status' => $condition,
                'is_available' => filter_var($isAvailable, FILTER_VALIDATE_BOOLEAN) ? 1 : 0,
            ]);

            $id = (int) $this->db->lastInsertId();

            Response::json([
                'success' => true,
                'message' => 'Produk berhasil disimpan ke database.',
                'data' => [
                    'id' => $id,
                    'item_code' => $itemCode,
                    'name' => $name,
                ],
            ], 201);
        } catch (Throwable $exception) {
            error_log('[ProductController] ' . $exception->getMessage());

            if ($exception instanceof \PDOException && $exception->getCode() === '23000') {
                Response::json([
                    'success' => false,
                    'message' => 'Kode produk sudah digunakan atau kategori tidak ditemukan.',
                ], 409);
                return;
            }

            Response::json([
                'success' => false,
                'message' => 'Produk gagal disimpan.',
            ], 500);
        }
    }
    public function show(array $params): void
    {
        $id = filter_var(
            $params['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            Response::json([
                'success' => false,
                'message' => 'ID produk tidak valid.'
            ], 400);
            return;
        }

        $statement = $this->db->prepare("
            SELECT
                i.id,
                i.category_id,
                c.name AS category_name,
                i.item_code,
                i.name,
                i.description,
                i.price,
                i.image_path,
                i.quantity,
                i.minimum_stock,
                i.location,
                i.condition_status,
                i.is_available,
                i.created_at,
                i.updated_at
            FROM items i
            LEFT JOIN categories c ON c.id = i.category_id
            WHERE i.id = :id
            LIMIT 1
        ");

        $statement->execute(['id' => $id]);
        $product = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            Response::json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.'
            ], 404);
            return;
        }

        Response::json([
            'success' => true,
            'data' => $product
        ]);
    }

    public function update(array $params): void
    {
        $id = filter_var(
            $params['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            Response::json([
                'success' => false,
                'message' => 'ID produk tidak valid.'
            ], 400);
            return;
        }

        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            Response::json([
                'success' => false,
                'message' => 'Body JSON tidak valid.'
            ], 400);
            return;
        }

        $fields = [];
        $values = [];

        $textFields = [
            'item_code' => 50,
            'name' => 150,
            'description' => null,
            'location' => null
        ];

        foreach ($textFields as $field => $maxLength) {
            if (!array_key_exists($field, $input)) {
                continue;
            }

            if (!is_string($input[$field])) {
                Response::json([
                    'success' => false,
                    'message' => "Field {$field} harus berupa teks."
                ], 422);
                return;
            }

            $value = trim($input[$field]);

            if (
                $field === 'item_code' &&
                ($value === '' || strlen($value) > 50)
            ) {
                Response::json([
                    'success' => false,
                    'message' => 'Kode produk wajib diisi (maksimal 50 karakter).'
                ], 422);
                return;
            }

            if (
                $field === 'name' &&
                ($value === '' || mb_strlen($value) > 150)
            ) {
                Response::json([
                    'success' => false,
                    'message' => 'Nama produk wajib diisi (maksimal 150 karakter).'
                ], 422);
                return;
            }

            $fields[] = "{$field} = :{$field}";
            $values[$field] = $value === '' ? null : $value;
        }

        if (array_key_exists('price', $input)) {
            if (
                !is_numeric($input['price']) ||
                (float) $input['price'] < 0
            ) {
                Response::json([
                    'success' => false,
                    'message' => 'Harga produk tidak valid.'
                ], 422);
                return;
            }

            $fields[] = 'price = :price';
            $values['price'] = number_format(
                (float) $input['price'],
                2,
                '.',
                ''
            );
        }

        foreach (['quantity', 'minimum_stock'] as $field) {
            if (!array_key_exists($field, $input)) {
                continue;
            }

            if (
                filter_var($input[$field], FILTER_VALIDATE_INT) === false ||
                (int) $input[$field] < 0
            ) {
                Response::json([
                    'success' => false,
                    'message' => "Field {$field} harus berupa bilangan bulat non-negatif."
                ], 422);
                return;
            }

            $fields[] = "{$field} = :{$field}";
            $values[$field] = (int) $input[$field];
        }

        if (array_key_exists('category_id', $input)) {
            $categoryId = $input['category_id'];

            if (
                $categoryId !== null &&
                (
                    filter_var($categoryId, FILTER_VALIDATE_INT) === false ||
                    (int) $categoryId < 1
                )
            ) {
                Response::json([
                    'success' => false,
                    'message' => 'Kategori tidak valid.'
                ], 422);
                return;
            }

            $fields[] = 'category_id = :category_id';
            $values['category_id'] = $categoryId === null
                ? null
                : (int) $categoryId;
        }

        if (array_key_exists('condition_status', $input)) {
            $condition = $input['condition_status'];

            if (!in_array(
                $condition,
                ['baik', 'rusak_ringan', 'rusak_berat'],
                true
            )) {
                Response::json([
                    'success' => false,
                    'message' => 'Kondisi produk tidak valid.'
                ], 422);
                return;
            }

            $fields[] = 'condition_status = :condition_status';
            $values['condition_status'] = $condition;
        }

        if (array_key_exists('is_available', $input)) {
            $available = filter_var(
                $input['is_available'],
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );

            if ($available === null) {
                Response::json([
                    'success' => false,
                    'message' => 'Status ketersediaan tidak valid.'
                ], 422);
                return;
            }

            $fields[] = 'is_available = :is_available';
            $values['is_available'] = $available ? 1 : 0;
        }

        if ($fields === []) {
            Response::json([
                'success' => false,
                'message' => 'Tidak ada data produk yang diperbarui.'
            ], 422);
            return;
        }

        try {
            $check = $this->db->prepare(
                'SELECT id FROM items WHERE id = :id LIMIT 1'
            );
            $check->execute(['id' => $id]);

            if (!$check->fetchColumn()) {
                Response::json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan.'
                ], 404);
                return;
            }

            $values['id'] = $id;

            $sql = "
                UPDATE items
                SET " . implode(', ', $fields) . ",
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ";

            $statement = $this->db->prepare($sql);
            $statement->execute($values);

            Response::json([
                'success' => true,
                'message' => 'Produk berhasil diperbarui.'
            ]);
        } catch (Throwable $exception) {
            error_log('[ProductController:update] ' . $exception->getMessage());

            if (
                $exception instanceof \PDOException &&
                $exception->getCode() === '23000'
            ) {
                Response::json([
                    'success' => false,
                    'message' => 'Kode produk sudah digunakan atau kategori tidak ditemukan.'
                ], 409);
                return;
            }

            Response::json([
                'success' => false,
                'message' => 'Produk gagal diperbarui.'
            ], 500);
        }
    }

    public function destroy(array $params): void
    {
        $id = filter_var(
            $params['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            Response::json([
                'success' => false,
                'message' => 'ID produk tidak valid.'
            ], 400);
            return;
        }

        try {
            $check = $this->db->prepare(
                'SELECT id FROM items WHERE id = :id LIMIT 1'
            );
            $check->execute(['id' => $id]);

            if (!$check->fetchColumn()) {
                Response::json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan.'
                ], 404);
                return;
            }

            $history = $this->db->prepare(
                'SELECT COUNT(*) FROM transactions WHERE item_id = :id'
            );
            $history->execute(['id' => $id]);

            if ((int) $history->fetchColumn() > 0) {
                Response::json([
                    'success' => false,
                    'message' => 'Produk tidak dapat dihapus karena memiliki riwayat transaksi.'
                ], 409);
                return;
            }

            $delete = $this->db->prepare(
                'DELETE FROM items WHERE id = :id'
            );
            $delete->execute(['id' => $id]);

            Response::json([
                'success' => true,
                'message' => 'Produk berhasil dihapus.'
            ]);
        } catch (Throwable $exception) {
            error_log('[ProductController:destroy] ' . $exception->getMessage());

            Response::json([
                'success' => false,
                'message' => 'Produk gagal dihapus.'
            ], 500);
        }
    }
}