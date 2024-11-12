/**
 * Copyright 2018 Google Inc. All Rights Reserved.
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *     http://www.apache.org/licenses/LICENSE-2.0
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

// If the loader is already loaded, just stop.
if (!self.define) {
  let registry = {};

  // Used for `eval` and `importScripts` where we can't get script URL by other means.
  // In both cases, it's safe to use a global var because those functions are synchronous.
  let nextDefineUri;

  const singleRequire = (uri, parentUri) => {
    uri = new URL(uri + ".js", parentUri).href;
    return registry[uri] || (
      
        new Promise(resolve => {
          if ("document" in self) {
            const script = document.createElement("script");
            script.src = uri;
            script.onload = resolve;
            document.head.appendChild(script);
          } else {
            nextDefineUri = uri;
            importScripts(uri);
            resolve();
          }
        })
      
      .then(() => {
        let promise = registry[uri];
        if (!promise) {
          throw new Error(`Module ${uri} didn’t register its module`);
        }
        return promise;
      })
    );
  };

  self.define = (depsNames, factory) => {
    const uri = nextDefineUri || ("document" in self ? document.currentScript.src : "") || location.href;
    if (registry[uri]) {
      // Module is already loading or loaded.
      return;
    }
    let exports = {};
    const require = depUri => singleRequire(depUri, uri);
    const specialDeps = {
      module: { uri },
      exports,
      require
    };
    registry[uri] = Promise.all(depsNames.map(
      depName => specialDeps[depName] || require(depName)
    )).then(deps => {
      factory(...deps);
      return exports;
    });
  };
}
define(['./workbox-f814c1de'], (function (workbox) { 'use strict';

  self.addEventListener('message', event => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
      self.skipWaiting();
    }
  });

  /**
   * The precacheAndRoute() method efficiently caches and responds to
   * requests for URLs in the manifest.
   * See https://goo.gl/S9QRab
   */
  workbox.precacheAndRoute([{
    "url": "images/about-banner.jpg",
    "revision": "dc6ca890f1e6e3d884a413fcb297e8dc"
  }, {
    "url": "images/about.png",
    "revision": "e5b48c747d637d410f3af987fc7e9444"
  }, {
    "url": "images/amr_email_logo.png",
    "revision": "f76e2f58a0d68da4ae9791e914847197"
  }, {
    "url": "images/app1.jpg",
    "revision": "b943eb8ce18d54c339550d7c86cb43a8"
  }, {
    "url": "images/app2.jpg",
    "revision": "06cd0a35d651e011124e8dc005777f90"
  }, {
    "url": "images/app3.jpg",
    "revision": "62d56c17df0e1fb7fd62d31eb352d7d8"
  }, {
    "url": "images/app4.jpg",
    "revision": "2e9f2fb1fa2e7fd84c968326f09f4351"
  }, {
    "url": "images/area.svg",
    "revision": "422911e041aa259ca75599c52fdad1f0"
  }, {
    "url": "images/arrow-inner.svg",
    "revision": "34140531bb3ea41d7614414656cb14e1"
  }, {
    "url": "images/arrow-left-icon.svg",
    "revision": "f3565c30f9c568c89bb79784c5b44ed1"
  }, {
    "url": "images/arrow-left.svg",
    "revision": "70c0c85be6301e7ec4928c1bd3458842"
  }, {
    "url": "images/arrow-menu.svg",
    "revision": "c07c8bf7cd72516b4c974d1aa13ed955"
  }, {
    "url": "images/arrow-minus.svg",
    "revision": "cef6fd97b5c44863269b3b16faca2c8c"
  }, {
    "url": "images/arrow-plus.svg",
    "revision": "65ccd481d8c485c50759e3ff0d318b0d"
  }, {
    "url": "images/arrow-right-icon.svg",
    "revision": "fc4f4e3ead8c3840d0183fe6fde10397"
  }, {
    "url": "images/arrow-right.svg",
    "revision": "3627dc0a000bb3ea5dc26c052d00cb6b"
  }, {
    "url": "images/assessment.png",
    "revision": "2d9164849738448b82f14d6b013f3b09"
  }, {
    "url": "images/back.svg",
    "revision": "098565e6a3230d3b1a9f50439ead35b2"
  }, {
    "url": "images/backgroud_slider.png",
    "revision": "3ceb4a4a849280499d161e205a199e54"
  }, {
    "url": "images/background-slider.png",
    "revision": "9641a01422d2bf59bb08a9146a8f38d8"
  }, {
    "url": "images/bathroom.svg",
    "revision": "be731c99e93ba5b503f566effd639fd5"
  }, {
    "url": "images/bedroom.svg",
    "revision": "a661d7b1fb932e5f3fe61db524a4aa03"
  }, {
    "url": "images/black-search.svg",
    "revision": "a94fcfa44ad5402a7ef3614b73c7bfa6"
  }, {
    "url": "images/brochure-image.png",
    "revision": "a4790eafcc8cc105d37be62ca628a029"
  }, {
    "url": "images/btn-next.svg",
    "revision": "d2f03e6fc321fb067e74122b51dd3ee8"
  }, {
    "url": "images/btn-prev.svg",
    "revision": "34e088554d7d5ef4b31679ab1d38a824"
  }, {
    "url": "images/calc.svg",
    "revision": "a9b9c907bc77f7c852451dcc756f01cd"
  }, {
    "url": "images/careers-banner.jpg",
    "revision": "fbecbc0147589aafe8e466eb05b26fff"
  }, {
    "url": "images/careers.jpg",
    "revision": "f751016504c124b288a47438ccaeaf49"
  }, {
    "url": "images/check.svg",
    "revision": "65ee299374b9ad6dfe0fd66c693374e1"
  }, {
    "url": "images/compare.svg",
    "revision": "29acacdcdf5fc62a3986ac6902c2b353"
  }, {
    "url": "images/connect-side-image.png",
    "revision": "76465ea066be92eea97c385eea260e37"
  }, {
    "url": "images/contact.jpg",
    "revision": "c842139918cb670437bacc7ef7d8ebda"
  }, {
    "url": "images/core-values.jpg",
    "revision": "7fc7098b073b0bf2e5b8983261878f0a"
  }, {
    "url": "images/download (4) 1.png",
    "revision": "d31311fe8e97036a4f2af246587128e4"
  }, {
    "url": "images/Ellington-properties-Logo 1.png",
    "revision": "3ddcd57948405ad15ef03a9ade57c552"
  }, {
    "url": "images/EMAAR_WORD_MARK_EN 1.png",
    "revision": "74cc8b265a3889d6d8cb238a78edd67c"
  }, {
    "url": "images/emar.png",
    "revision": "02da32b95f9d6f3c5ae52c145ca93e1f"
  }, {
    "url": "images/favicon.svg",
    "revision": "2bf56d1d427a8417890bd076484db771"
  }, {
    "url": "images/filters.svg",
    "revision": "c68349e45b67533944227734babc4318"
  }, {
    "url": "images/footer-logo.png",
    "revision": "7e87d03bdc31d193fc19be7ccf122fd1"
  }, {
    "url": "images/footer-logo.svg",
    "revision": "040da78479e023743e21be8890a1cbee"
  }, {
    "url": "images/heart-fill.svg",
    "revision": "7b6d193e086c31bf834bad48ac8e694a"
  }, {
    "url": "images/heart.svg",
    "revision": "04f7da46494aa7f55e6f51ae04d76cee"
  }, {
    "url": "images/home-banner.jpg",
    "revision": "b472b6951cd6434c33df1f2b48cf8901"
  }, {
    "url": "images/icon-back.svg",
    "revision": "098565e6a3230d3b1a9f50439ead35b2"
  }, {
    "url": "images/icon-brochure.svg",
    "revision": "695a4150c3f4012d156b8268ad419b80"
  }, {
    "url": "images/icon-facebook.svg",
    "revision": "ed9eb025aa8658c195c30405657c7c2f"
  }, {
    "url": "images/icon-instagram.svg",
    "revision": "6e64086dff60c9c0a2c72d823b69ec0e"
  }, {
    "url": "images/icon-li-team.svg",
    "revision": "6be64aaad93529f2c7b4c133ee3d0bf5"
  }, {
    "url": "images/icon-linkedin.svg",
    "revision": "d1156c925f5516a7ac5ecb472b2d789a"
  }, {
    "url": "images/icon-mission.svg",
    "revision": "e81f0268e06bcf801cbfa7749cc4f6ba"
  }, {
    "url": "images/icon-select.svg",
    "revision": "cf768badde98e8214a45f4ba6d4efefc"
  }, {
    "url": "images/icon-tiktok.svg",
    "revision": "43f39b0fb1c8cf6bb6d986f92fe2767f"
  }, {
    "url": "images/icon-twitter.svg",
    "revision": "00676a92e0bdfd04c605ad1f3d7ee3cc"
  }, {
    "url": "images/icon-vision.svg",
    "revision": "d4e1a8fd613be144d959c1ce60e8e6c2"
  }, {
    "url": "images/Icon01.svg",
    "revision": "41460d27de9caa60beec623a13883966"
  }, {
    "url": "images/Icon02.svg",
    "revision": "1aafbe5aecb8c8483529c421cb322cb6"
  }, {
    "url": "images/inner-blog-2.jpg",
    "revision": "dc153fc9f8b77ed07f6a4a8777bef843"
  }, {
    "url": "images/inner-blog.jpg",
    "revision": "81323b8faef05795aac457588d368c66"
  }, {
    "url": "images/insight-1.jpg",
    "revision": "776ca6cfd7ff8fb87b7b533fc054a2ff"
  }, {
    "url": "images/insight-2.jpg",
    "revision": "8cf1a2b93b9001b4ff044075802eecb6"
  }, {
    "url": "images/insight-3.jpg",
    "revision": "3b11519c272562487e618e7294de9d08"
  }, {
    "url": "images/list-form-min.jpg",
    "revision": "842f5046dbb0a4c148a88c098de29ec8"
  }, {
    "url": "images/list-form.jpg",
    "revision": "4ee2789ae508568622c0e9e6fb7cb44d"
  }, {
    "url": "images/loader-logo.svg",
    "revision": "c1a462d25e22e735dc780c38893eb8ff"
  }, {
    "url": "images/location.svg",
    "revision": "9d09bd985cf4550ecca126198c140f59"
  }, {
    "url": "images/login-bg-min.jpg",
    "revision": "3f554666fe7b480ef38ff202d1a2a328"
  }, {
    "url": "images/login-bg.jpg",
    "revision": "522886ccff74545621823a5562df5afa"
  }, {
    "url": "images/logo-footer.svg",
    "revision": "040da78479e023743e21be8890a1cbee"
  }, {
    "url": "images/logo-h.svg",
    "revision": "bd0483b8763805141301fd34aa0cd002"
  }, {
    "url": "images/logo.png",
    "revision": "a3074dcdcb807c1b45ecd47cb33a8bfb"
  }, {
    "url": "images/logo.svg",
    "revision": "bd0483b8763805141301fd34aa0cd002"
  }, {
    "url": "images/management-up.png",
    "revision": "bfc09c27fb3937dcb06a7372b52e9f9b"
  }, {
    "url": "images/map-image.png",
    "revision": "dd4f1e538b3d4cc05486f0efa7b714ef"
  }, {
    "url": "images/maps-pin.png",
    "revision": "d4afc653f01fc432d8224c33f34c9f8d"
  }, {
    "url": "images/media.svg",
    "revision": "725fa4a2ac9640425ba4ea5ce5be7fa9"
  }, {
    "url": "images/mission-image.png",
    "revision": "4976bb0e19b0fc993462a76e9a4933a3"
  }, {
    "url": "images/mortage.svg",
    "revision": "0950efa34d1878caf40ee5ab45aa8f90"
  }, {
    "url": "images/offplan-banner.jpg",
    "revision": "7c344f7aa485886fc459b4818f6e0128"
  }, {
    "url": "images/partner-2.png",
    "revision": "8bae87470897fdc8d2ef91b3574442c0"
  }, {
    "url": "images/partnert-4.png",
    "revision": "0937d4c9e66fbff34237362d3a34f3bd"
  }, {
    "url": "images/phone.svg",
    "revision": "8bc280483989d087553855b13146d721"
  }, {
    "url": "images/platform-1.svg",
    "revision": "65f3ac16ca0525172fec6ac61b82c618"
  }, {
    "url": "images/platform-2.svg",
    "revision": "d1454b72de47fab3b7dbbfb54d2181b9"
  }, {
    "url": "images/platform-3.svg",
    "revision": "1511196f264d78785f93fb5e3e5faa5f"
  }, {
    "url": "images/polygon.png",
    "revision": "2e2c7c2693eea868389a2660cd97096e"
  }, {
    "url": "images/prescott-logo 1.png",
    "revision": "283513bace4becc7e6ce455a8dd45546"
  }, {
    "url": "images/propretry-managemenet-section.jpg",
    "revision": "40315dda18eba7ecc3993bb4a328437b"
  }, {
    "url": "images/purposeTab.svg",
    "revision": "f2968e5eb52bde88989a51291524345b"
  }, {
    "url": "images/quotation-a.svg",
    "revision": "b02959ec103da2b90bf63a4898c41e18"
  }, {
    "url": "images/quotation-b.svg",
    "revision": "daec4a7f9672e986758c289f06e6072a"
  }, {
    "url": "images/range-arrow.svg",
    "revision": "2ff72c81c2a88d86105ed180d2014408"
  }, {
    "url": "images/residential.svg",
    "revision": "5e40280703ff12703ddad3fe4bb5861f"
  }, {
    "url": "images/scroll-up.svg",
    "revision": "de7f539df3df96780e909116865a10c7"
  }, {
    "url": "images/search.svg",
    "revision": "7df6f717f483c83f5729e03a7e32c18e"
  }, {
    "url": "images/similar.svg",
    "revision": "1c665c59aea10edf0ee9d10b3b6096f5"
  }, {
    "url": "images/slide-next.svg",
    "revision": "a32f71f4f849cfc54b251152769e4946"
  }, {
    "url": "images/slide-prev.svg",
    "revision": "05f3c1efbeccc71dbe41a690503f2d0a"
  }, {
    "url": "images/stats.svg",
    "revision": "9d01ffd5b4a669181584bb33eb4bcecf"
  }, {
    "url": "images/swiper-next.svg",
    "revision": "a4faf885c64d945cc58b145b2686aba8"
  }, {
    "url": "images/swiper-prev.svg",
    "revision": "65f6d99d87a67122ac2b26437de2afaf"
  }, {
    "url": "images/team-1.jpg",
    "revision": "10752f77c35491012baf125d061e4fb8"
  }, {
    "url": "images/team-2.jpg",
    "revision": "5c738e8f61ce9f0f6e746da77bcc20ac"
  }, {
    "url": "images/team-3.jpg",
    "revision": "7659e9e34a96e3a505c40396b95c708c"
  }, {
    "url": "images/team-4.jpg",
    "revision": "6454e904bc8a58f9f0acecf33b209d24"
  }, {
    "url": "images/team.jpg",
    "revision": "d3f76328f4e528c962371cab94314659"
  }, {
    "url": "images/value-1.svg",
    "revision": "9c5650ffd4e7ce554c4337eeb91118be"
  }, {
    "url": "images/value-2.svg",
    "revision": "caa96f633a16248c2cab73ce8c7aff01"
  }, {
    "url": "images/value-3.svg",
    "revision": "179448c6cf5991cfe4a2a0271d15be06"
  }, {
    "url": "images/value-4.svg",
    "revision": "20dce41d2ac71915b9e07ffbe5ed4fa2"
  }, {
    "url": "images/value-5.svg",
    "revision": "bd258d894bcbb4c91cd4fbd22c35c08a"
  }, {
    "url": "images/vision-image.png",
    "revision": "6f45412a9243b28fdf1a92ac74975c75"
  }, {
    "url": "images/whatsapp.svg",
    "revision": "ba2eb69423d843cbfbf566edb70c5b7a"
  }, {
    "url": "manifest.json",
    "revision": "9e00d3d643c8e73256f7fe3919d84c13"
  }], {});
  workbox.cleanupOutdatedCaches();

}));
//# sourceMappingURL=sw-dev.js.map
