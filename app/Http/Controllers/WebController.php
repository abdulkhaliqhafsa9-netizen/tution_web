<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Webcontroller extends Controller
{

    public function weblayout() {

        return view('layouts.weblayout');
    }

    public function index() {

        return view('web.index');
    }

    public function about() {

        return view('web.about');
    }

    public function contact() {

        return view('web.contact');
    }

    public function course_details() {

        return view('web.course_details');

    }

    public function courses() {

        return view('web.courses');
    }

    public function events() {

        return view('web.events');
    }

    public function pricing() {

        return view('web.pricing');
    }

    public function starter_pages() {

        return view('web.starter_pages');
    }

    public function trainers() {

        return view('web.trainers');
    }
}
