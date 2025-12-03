<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Template;

class TemplateController extends Controller
{
    public function index(){
        $templates = Template::with('country')->get();
        return response()->json($templates);
    }

    public function store(Request $request){
        $request->validate([
            'template_name' => 'required',
            'country_id' => 'required | exists:countries,id',
            'template_html' => 'required',
        ]);

        $template = Template::create([
            'template_name' => $request->template_name,
            'country_id' => $request->country_id,
            'template_html' => $request->template_html,
        ]);
        return response()->json(['message' => 'Template added Successfully.', 'template' => $template]);
    }

    public function show($id){
        $template = Template::with('country')->findOrFail($id);
        return response()->json($template);
    }

    public function update(Request $request, $id){
        $request->validate([
            'template_name' => 'required',
            'country_id' => 'required | exists:countries,id',
            'template_html' => 'required'
        ]);

        $template = Template::findOrFail($id);
        $template->update([
            'template_name' => $request->template_name,
            'country_id' => $request->country_id,
            'template_html' => $request->template_html
        ]);
        return response()->json(['message' => 'Temlate Update Successfully.', 'template' => $template]);
    }

    public function destroy($id){
        $template = Template::findOrFail($id);
        $template->delete();

        return response()->json(['message' => 'Template Delete Successfully.']);
    }
}
