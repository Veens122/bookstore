@extends('layouts.app')
@section('content')

<div class="page-content">
    <!-- inner page banner -->
    <div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm"
        style="background-image:url(assets/images/background/bg3.jpg);">
        <div class="container">
            <div class="dz-bnr-inr-entry">
                <h1>Blog Grid No Sidebar</h1>
                <nav aria-label="breadcrumb" class="breadcrumb-row">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> Home</a></li>
                        <li class="breadcrumb-item">Blog Grid No Sidebar</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <!-- inner page banner End-->
    <!-- Blog Large -->
    <section class="content-inner-1 bg-img-fix">
        <div class="container">
            <div class="row">
                @forelse($blogs as $blog)
                <div class="col-md-6 col-md-6">
                    <div class="dz-blog style-1 bg-white m-b30">
                        <div class="dz-media dz-img-effect zoom">
                            <img src="{{ $blog->image}}" alt="">
                        </div>
                        <div class="dz-info">
                            <h4 class="dz-title">
                                <a href="blog-details.html">"{{ $blog->title}}"</a>
                            </h4>
                            <p class="m-b0">{{ Str::limit($blog->content, 150) }}
                                <a href="" class="text-primary">Read more</a>
                            </p>
                            <div class="dz-meta meta-bottom">
                                <ul class="border-0 pt-0">
                                    <li class="post-date"><i
                                            class="far fa-calendar fa-fw m-r10"></i>{{ $blog->created_at->format('j F, Y') }}
                                    </li>
                                    <li class="post-author"><i class="far fa-user fa-fw m-r10"></i>By <a
                                            href="javascript:void(0);"> {{ $blog->user->name }}</a></li>
                                    <li class="post-comment"><a href="javascript:void(0);"><i
                                                class="far fa-comment-alt fa-fw"></i><span>{{ $blog->category->name }}</span></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                @empty
                <div class="col-md-12">
                    <p class="text-danger text-center">No Blog post available</p>
                </div>
                @endforelse

            </div>
            <nav aria-label="Blog Pagination">
                <div class="row">
                    <div class="col-md-12">
                        <p>{{ $blogs->links() }}</p>
                    </div>
                </div>
                <!-- <ul class="pagination text-center style-1 p-t20">
                    <li class="page-item"><a class="page-link prev" href="javascript:void(0);">Prev</a></li>
                    <li class="page-item"><a class="page-link active" href="javascript:void(0);">1</a></li>
                    <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                    <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                    <li class="page-item"><a class="page-link next" href="javascript:void(0);">Next</a></li>
                </ul> -->
            </nav>
        </div>
    </section>
</div>

@endsection