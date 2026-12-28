@extends('front.layout', ['navCurrent' => 'members', 'bodyClass' => 'member'])

@section('content')
@include('front.partials.page-hero', ['title' => $member->name, 'crumbs' => array_filter([$membersPage ? [$membersPage->title, $membersPage->url()] : null])])

<section class="section">
    <div class="container">
        @include('front.partials.profile', [
            'person' => $member,
            'showBio' => true,
            'actions' => $membersPage ? [[__('site.all_members'), $membersPage->url(), 'btn--outline']] : [],
        ])
    </div>
</section>

@endsection
