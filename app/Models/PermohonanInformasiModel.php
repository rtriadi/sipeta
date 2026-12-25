<?php

namespace App\Models;

/**
 * Legacy model kept as alias to InformasiPublikModel because permohonan_informasi
 * table was replaced by informasi_publik + informasi_publik_detail in production.
 */
class PermohonanInformasiModel extends InformasiPublikModel
{
}
