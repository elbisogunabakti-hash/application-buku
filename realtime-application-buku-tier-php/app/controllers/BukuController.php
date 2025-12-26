<?php

class BukuController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $bukuModel = new Buku($db);
        $this->service = new BukuService($bukuModel);
    }

    // GET /api/buku
    public function index() {
        try {
            $result = $this->service->getAll();
            $this->success($result, 'Data buku berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data: ' . $e->getMessage(), 500);
        }
    }

    // GET /api/buku/{id}
    public function show($id) {
        try {
            $result = $this->service->getById((int)$id);
            if ($result) {
                $this->success($result, 'Data buku ditemukan');
            } else {
                $this->error('Data buku tidak ditemukan', 404);
            }
        } catch (Exception $e) {
            $this->error('Gagal mengambil data: ' . $e->getMessage(), 500);
        }
    }

    // POST /api/buku
    public function create() {
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidak valid', 400);
        }

        try {
            $created = $this->service->create($input);
            $this->success($created, 'Buku berhasil ditambahkan', 201);
        } catch (Exception $e) {
            $this->error('Error: ' . $e->getMessage(), 500);
        }
    }

    // PUT /api/buku/{id}
    public function update($id) {
        if (!$id || !is_numeric($id)) {
            $this->error('ID tidak valid', 400);
        }

        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidak valid', 400);
        }

        try {
            $this->service->update((int)$id, $input);
            $this->success(null, 'Data buku berhasil diperbarui');
        } catch (Exception $e) {
            $this->error('Error: ' . $e->getMessage(), 500);
        }
    }

    // DELETE /api/buku/{id}
    public function delete($id) {
        if (!$id || !is_numeric($id)) {
            $this->error('ID tidak valid', 400);
        }

        try {
            $this->service->delete((int)$id);
            $this->success(null, 'Buku berhasil dihapus');
        } catch (Exception $e) {
            $this->error('Error: ' . $e->getMessage(), 500);
        }
    }
}
