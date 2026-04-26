<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
  public function toResponse($request)
  {
    // Redirect ke dashboard setelah login
    return redirect()->intended('/dashboard');
  }
}
