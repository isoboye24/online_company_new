<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Models\Project;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProjectController extends Controller
{
    public function index(){
        $projects = Project::latest()->get();
        return view('admin.backend.projects.index', compact('projects'));
    }

    public function create(){
        $categories = PortfolioCategory::latest()->get();
        return view('admin.backend.projects.create', compact('categories'));
    }

    public function store(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(1076,550)->save(public_path('upload/project/'.$name_gen));
            $save_url = 'upload/project/'.$name_gen;

            $project = Project::create([
                'title' => $request->title,
                'slug' => strtolower(str_replace(' ', '-', $request->title)),
                'client' => $request->client,
                'service' => $request->service,
                'duration' => $request->duration,
                'link' => $request->link,
                'description' => $request->description,
                'image' => $save_url ?? 'upload/no_image.jpg',
            ]);

            if ($request->has('category_ids')) {
                $project->categories()->attach($request->category_ids);
            }

            $notification = array(
                'message' => 'Project Inserted Successfully',
                'alert-type' => 'success'
            );
        }
        else{
            $notification = array(
                    'message' => 'Please, fill up all the fields',
                    'alert-type' => 'warning'
                );
        }
        return redirect()->route('admin.backend.projects.index')->with($notification);
    }

    public function edit($id){
        $categories = PortfolioCategory::latest()->get();
        $project = Project::find($id);
        return view('admin/backend/projects.edit', compact('project', 'categories'));
    }

    public function update(Request $request)
    {
        $project_id = $request->id;
        $project = Project::findOrFail($project_id);

        $data = [
            'title' => $request->title,
            'slug' => strtolower(str_replace(' ', '-', $request->title)),
            'client' => $request->client,
            'service' => $request->service,
            'duration' => $request->duration,
            'link' => $request->link,
            'description' => $request->description,
        ];

        // Handle image if uploaded
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306, 618)->save(public_path('upload/project/' . $name_gen));
            $save_url = 'upload/project/' . $name_gen;

            // Delete old image
            if ($project->image && file_exists(public_path($project->image))) {
                unlink(public_path($project->image));
            }

            $data['image'] = $save_url;
        }

        // Update project
        $project->update($data);

        // Sync categories (this will add new and remove unselected)
        $project->categories()->sync($request->category_ids ?? []);

        $notification = [
            'message' => 'Project Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('admin.backend.projects.index')->with($notification);
    }

    public function destroy($id){
        $item = Project::find($id);

        if (!$item) {
            return redirect()->route('admin.backend.projects.index')->with([
                'message' => 'Project not found',
                'alert-type' => 'error'
            ]);
        }

        // Detach categories from pivot table
        $item->categories()->detach();

        // Delete image safely
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.backend.projects.index')->with([
            'message' => 'Project deleted successfully',
            'alert-type' => 'success'
        ]);
    }

}
