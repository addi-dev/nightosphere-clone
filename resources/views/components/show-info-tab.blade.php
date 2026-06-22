{{-- resources/viwes/components/show-info-tab.php --}}
@props(['show'])
<section>
    <div class="w-50 h-50" style="background: url({{ url('images/backgrounds/'.$show->background_image) }})">
    </div>
    <div>
        <div>
            <div>
                <div>
                    <div>
                        <div></div>
                        <div>
                            <div>
                                <div class="font-['FredBurger'] font-extralight">
                                    <button>
                                        <span>قصة البرنامج</span><span></span>
                                    </button>
                                    <button>
                                        <span>الانطباعات</span><span></span></button>
                                    <button>
                                        <span>المعلومات الفنية</span><span></span></button>
                                    <button>
                                        <span>تحميل</span><span></span>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <div>
                                    <button>
                                        <div>قصة البرنامج</div>
                                        <div></div>
                                    </button>
                                    <div>
                                        <div>
                                            <div>
                                                <div class="">
                                                    <img width="" height="" src="" class="" alt="" srcset="" sizes="" />
                                                </div>
                                            </div>
                                            <div class="">
                                                <div class="">
                                                    <p>
                                                        <span style="">{{ $show->synopsis}}</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div></div>
                                        </div>
                                        </divid=>
                                    </div>
                                    <div class="" id="">
                                        <button aria-controls="" class="">
                                            <div class="">الانطباعات</div>
                                            <div class=""></div>
                                        </button>
                                        <div class="" id="" aria-expanded="">
                                            <div class="">
                                                <div class="">
                                                    <h6 class="" style="">
                                                        <span class="">Rotten Tomatoes</span><span class="">100%</span>
                                                    </h6>
                                                    <div class="">
                                                        <div class="" style="">
                                                            <span class="">100%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <h6 class="" style="">
                                                        <span class="">Google</span><span class="">93%</span>
                                                    </h6>
                                                    <div class="">
                                                        <div class="" style="">
                                                            <span class="">93%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <h6 class="" style="">
                                                        <span class="">imdb</span><span class="">72%</span>
                                                    </h6>
                                                    <div class="">
                                                        <div class="" style="">
                                                            <span class="">72%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=""></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="" id="">
                                        <button aria-controls="" class="">
                                            <div class="">
                                                المعلومات الفنية
                                            </div>
                                            <div class=""></div>
                                        </button>
                                        <div class="" id="" aria-expanded="">
                                            <div class="">
                                                <div class="">
                                                    <div class="font-['Amman']">
                                                        <style>
                                                        .highlight {
                                                        color: {{$show->color}};
                                                        }
                                                        </style>
                                                        <p style="">
                                                            <span style="">العنوان<span style="" class="highlight">
                                                                    {{ $show->title_ar}}</span></span>
                                                        </p>
                                                        <p style="">
                                                            <span>العنوان الأصلي</span>
                                                            <span class="highlight">{{$show->title_original}}</span>
                                                        </p>
                                                        <p style="">
                                                            <span style="">العنوان بالدبلجة العربية الرسمية</span>
                                                            <span style="" class="highlight">{{ $show->title_dubbed}}</span>
                                                        </p>
                                                        <p style="text-align: right; font-family: Amman; font-size: 20px;">
                                                            سنة الإنتاج:
                                                            <span class="highlight">{{ $show->year_start }}</span>
                                                            @if ( ! $show->year_end)
                                                            –
                                                            <span  class="highlight">{{ $show->year_end }}</span>
                                                            @endif
                                                        </p>
                                                        <p>
                                                            <span>من تأليف</span>
                                                            @foreach ($show->authors as $author)
                                                            <span class="highlight">
                                                                {{ $author->name_ar }}
                                                            </span>
                                                            @if (! $loop->last)
                                                            ,
                                                            @endif
                                                            @endforeach
                                                        </p>
                                                        <p style="">
                                                            <span style="">من إنتاج&nbsp;<span
                                                                    style="" class="highlight">{{ $show->studio->name}}</span>&nbsp;</span>
                                                        </p>
                                                        <p style="">
                                                            <span>نوع –</span>
                                                            @foreach ($show->genres as $genre)
                                                                <span class="highlight">{{ $genre->name_ar}}</span>
                                                                @if (! $loop->last)
                                                                    –
                                                                @endif
                                                            @endforeach
                                                        </p>
                                                        <p style="">
                                                            <span style="">عدد الحلقات –
                                                                <span class="highlight">{{ $show->episodes->count()}}</span></span>
                                                        </p>
                                                        <p>
                                                            <span style="">عدد المواسم –
                                                                <span class="highlight">{{ $show->seasons->count()}}</span></span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class=""></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <button aria-controls="" class="">
                                            <div class="">تحميل</div>
                                            <div class=""></div>
                                        </button>
                                        <div class="" id="" aria-expanded="">
                                            <div class="">
                                                <div class="">
                                                    <div>
                                                        <p class="text-[#ff0000] font-['NightoBOLD'] text-[32px]">
                                                            <span>نعتذر لكن هذا البرنامج غير متوفر للتحميل
                                                                حالياً</span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div></div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</section>