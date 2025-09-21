<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmailCampaignController extends Controller
{
    public function index()
    {
        return view('email-campaigns.index');
    }

    public function create()
    {
        return view('email-campaigns.create');
    }

    public function store(Request $request)
    {
        // منطق حفظ الحملة
        return redirect()->route('email-campaigns.index')->with('success', 'تم إنشاء الحملة بنجاح!');
    }

    public function preview($id)
    {
        // منطق معاينة الحملة
        return view('email-campaigns.preview');
    }

    public function sendTest(Request $request, $id)
    {
        // منطق إرسال اختبار
        return back()->with('success', 'تم إرسال الاختبار بنجاح!');
    }
}
