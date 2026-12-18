@extends('errors._base')
@section('code', '403')
@section('title', 'Akses ditolak')
@section('message', (isset($exception) && $exception->getMessage()) ? $exception->getMessage() : 'Akun Anda tidak memiliki izin untuk membuka halaman ini.')
