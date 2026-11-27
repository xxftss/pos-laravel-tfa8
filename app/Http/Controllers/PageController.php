<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use App\Models\UserAccount;
use Illuminate\Http\Request;
class PageController extends Controller
{
 public function home(Request $request) {
  return view('home', ['customerCount' => $request->user() ? Customer::count() : null,
   'userCount' => $request->user() ? UserAccount::count() : null]);
 }
 public function about() { return view('about'); }
}
