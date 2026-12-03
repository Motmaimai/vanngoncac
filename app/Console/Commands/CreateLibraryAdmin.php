<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateLibraryAdmin extends Command
{
    protected $signature = 'library:admin';

    protected $description = 'Tạo tài khoản quản trị Vạn Ngôn Các';

    public function handle(): int
    {
        $data = [
            'name' => $this->ask('Tên quản trị viên'),
            'email' => $this->ask('Email'),
            'password' => $this->secret('Mật khẩu (ít nhất 12 ký tự)'),
        ];
        $validation = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', Password::min(12)],
        ]);
        if ($validation->fails()) {
            foreach ($validation->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        (new User($validation->validated()))->forceFill(['is_admin' => true])->save();
        $this->info('Đã tạo tài khoản quản trị.');

        return self::SUCCESS;
    }
}
