<?php

namespace App\Exceptions;

use RuntimeException;

/** Aksi sengaja ditolak aturan bisnis; pesannya aman ditampilkan ke admin. */
class ActionBlockedException extends RuntimeException {}
