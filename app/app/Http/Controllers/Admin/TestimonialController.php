<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use SortsRecords;

    public function index(): View
    {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::with('photo')->ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['is_published' => true, 'sort_order' => Testimonial::nextSortOrder()])]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= Testimonial::nextSortOrder();
        $testimonial = Testimonial::create($data);
        ActivityLogger::log('created', 'Criou o testemunho «'.$this->name($testimonial).'»', $testimonial);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testemunho criado.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $testimonial->sort_order;
        $testimonial->update($data);
        ActivityLogger::log('updated', 'Editou o testemunho «'.$this->name($testimonial).'»', $testimonial);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testemunho guardado.');
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, Testimonial::query());
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();
        ActivityLogger::log('deleted', 'Eliminou o testemunho «'.$this->name($testimonial).'»');

        return redirect()->route('admin.testimonials.index')->with('success', 'Testemunho eliminado.');
    }

    private function name(Testimonial $model): string
    {
        return (string) ($model->name ?? $model->author_name);
    }
}
