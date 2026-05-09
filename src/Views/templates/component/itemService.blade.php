  <div class="item-sukien">
      <div class="img-sukien ">
          <a class="text-decoration-none scale-img img aspect-[300/200]" href="{{ url('slugweb', ['slug' => $news['slugvi']]) }} " title="{{ $news['namevi'] }}">
              <img width="387" height="280" class="w-100 lazy" onerror="this.src='{{ thumbs('thumbs/387x280x1/assets/images/noimage.png') }}';" data-src="{{ assets_photo('news', '387x280x1', $news['photo'], 'thumbs') }}" alt="{{ $news['namevi'] }}">
          </a>
      </div>
      <div class="content-sukien">
          <h3 class="mb-0">
              <a class="name-sukien hover-a text-split" href="{{ url('slugweb', ['slug' => $news['slugvi']]) }}">
                  {{ $news->namevi }}
              </a>
          </h3>
          <div class="box-time d-flex justify-between align-items-center">
              <div class="time-le">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22" viewBox="0 0 20 22" fill="none">
                      <path d="M4.2 0.920166C3.74062 0.920166 3.36 1.30079 3.36 1.76017V2.60017H0.84C0.620156 2.60017 0.397031 2.68056 0.239531 2.8397C0.0803905 2.9972 0 3.22032 0 3.44017V20.2402C0 20.46 0.0803905 20.6831 0.239531 20.8423C0.397031 20.9998 0.620156 21.0802 0.84 21.0802H18.48C18.6998 21.0802 18.923 20.9998 19.0821 20.8423C19.2396 20.6831 19.32 20.46 19.32 20.2402V3.44017C19.32 3.22032 19.2396 2.9972 19.0821 2.8397C18.923 2.68056 18.6998 2.60017 18.48 2.60017H15.96V1.76017C15.96 1.30079 15.5794 0.920166 15.12 0.920166H14.28C13.8206 0.920166 13.44 1.30079 13.44 1.76017V2.60017H5.88V1.76017C5.88 1.30079 5.49937 0.920166 5.04 0.920166H4.2ZM4.2 1.76017H5.04V4.28017H4.2V1.76017ZM14.28 1.76017H15.12V4.28017H14.28V1.76017ZM0.84 3.44017H3.36V4.28017C3.36 4.73954 3.74062 5.12017 4.2 5.12017H5.04C5.49937 5.12017 5.88 4.73954 5.88 4.28017V3.44017H13.44V4.28017C13.44 4.73954 13.8206 5.12017 14.28 5.12017H15.12C15.5794 5.12017 15.96 4.73954 15.96 4.28017V3.44017H18.48V6.38017H0.84V3.44017ZM0.84 7.22017H18.48V20.2402H0.84V7.22017ZM3.36 8.90017V18.5602H15.96V8.90017H3.36ZM4.2 9.74017H6.3V11.8402H4.2V9.74017ZM7.14 9.74017H9.24V11.8402H7.14V9.74017ZM10.08 9.74017H12.18V11.8402H10.08V9.74017ZM13.02 9.74017H15.12V11.8402H13.02V9.74017ZM4.2 12.6802H6.3V14.7802H4.2V12.6802ZM7.14 12.6802H9.24V14.7802H7.14V12.6802ZM10.08 12.6802H12.18V14.7802H10.08V12.6802ZM13.02 12.6802H15.12V14.7802H13.02V12.6802ZM4.2 15.6202H6.3V17.7202H4.2V15.6202ZM7.14 15.6202H9.24V17.7202H7.14V15.6202ZM10.08 15.6202H12.18V17.7202H10.08V15.6202ZM13.02 15.6202H15.12V17.7202H13.02V15.6202Z" fill="white" />
                  </svg>
                  {{\Carbon\Carbon::parse($news['created_at'])->format('d/m/Y')}}
              </div>
              <div class="time-ri">
                  <a href="{{ url('slugweb', ['slug' => $news['slugvi']]) }}" class="d-inline-block">
                      Chi tiết <img width="24" height="24" src="assets/images/cong.png" alt="{{ $news['namevi'] }}">
                  </a>
              </div>
          </div>
      </div>
  </div>
