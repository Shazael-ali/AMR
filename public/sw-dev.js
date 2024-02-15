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
define(['./workbox-4b7c5883'], (function (workbox) { 'use strict';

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
    "revision": "cdf483740a213cb2c6e03a60c05813b4"
  }, {
    "url": "images/arrow-inner.svg",
    "revision": "f0251b9327a2b7b00dff6e0acdf1f711"
  }, {
    "url": "images/arrow-left.svg",
    "revision": "bd3566f757eb176aa7c1a4cd0911d38a"
  }, {
    "url": "images/arrow-menu.svg",
    "revision": "919b989313987a94b32ed92cfe1b6cfc"
  }, {
    "url": "images/arrow-minus.svg",
    "revision": "d66cf27e0d3279aed891cdcc864bffce"
  }, {
    "url": "images/arrow-plus.svg",
    "revision": "92cd68e209086c72ed9eba779493afef"
  }, {
    "url": "images/arrow-right.svg",
    "revision": "584f667689e7f004ac44d259c3d080c3"
  }, {
    "url": "images/assessment.png",
    "revision": "2d9164849738448b82f14d6b013f3b09"
  }, {
    "url": "images/back.svg",
    "revision": "75e642ecd4c42f686ab88fe2b2722d1e"
  }, {
    "url": "images/bathroom.svg",
    "revision": "f578dbb2c20786a57d4e8820cc0b546f"
  }, {
    "url": "images/bedroom.svg",
    "revision": "c8538ccd622826bba8f1979eb8fba358"
  }, {
    "url": "images/black-search.svg",
    "revision": "accbce0829043b921438ef06a2ee8624"
  }, {
    "url": "images/brochure-image.png",
    "revision": "a4790eafcc8cc105d37be62ca628a029"
  }, {
    "url": "images/btn-next.svg",
    "revision": "694e96ae322cc7042dbb8e15cfb5b373"
  }, {
    "url": "images/btn-prev.svg",
    "revision": "c2321a17e634ebd2ee0932b443110b34"
  }, {
    "url": "images/calc.svg",
    "revision": "0058a6beed9ceb729c80ac9ac65c214c"
  }, {
    "url": "images/careers-banner.jpg",
    "revision": "fbecbc0147589aafe8e466eb05b26fff"
  }, {
    "url": "images/careers.jpg",
    "revision": "f751016504c124b288a47438ccaeaf49"
  }, {
    "url": "images/check.svg",
    "revision": "c308ab8eaaaf011a81d0ba98e99c8be4"
  }, {
    "url": "images/compare.svg",
    "revision": "ab47effe396d2c47c2616947ffd5b624"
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
    "revision": "a8542ec278ba34392b6acf4d088b2781"
  }, {
    "url": "images/filters.svg",
    "revision": "f895f194cadd6513174930dc53216067"
  }, {
    "url": "images/footer-logo.png",
    "revision": "7e87d03bdc31d193fc19be7ccf122fd1"
  }, {
    "url": "images/footer-logo.svg",
    "revision": "8eabf665b73136437bc0637da8574ff6"
  }, {
    "url": "images/heart-fill.svg",
    "revision": "777512e0fe49d03c1becdaf487dc3a6f"
  }, {
    "url": "images/heart.svg",
    "revision": "52345253cbfddd58e3c25011ab21ef39"
  }, {
    "url": "images/home-banner.jpg",
    "revision": "b472b6951cd6434c33df1f2b48cf8901"
  }, {
    "url": "images/icon-back.svg",
    "revision": "75e642ecd4c42f686ab88fe2b2722d1e"
  }, {
    "url": "images/icon-brochure.svg",
    "revision": "6a3a3b7957e4eb931cf1a2214826498e"
  }, {
    "url": "images/icon-facebook.svg",
    "revision": "da003b6af73dcac458f37e1791e6ee20"
  }, {
    "url": "images/icon-instagram.svg",
    "revision": "a98a97651bf0212ce188c041d1e624f0"
  }, {
    "url": "images/icon-li-team.svg",
    "revision": "0994137014f15d6c404308acafb06a78"
  }, {
    "url": "images/icon-linkedin.svg",
    "revision": "eff995b30ebdebf8dfbc42fff90d6e92"
  }, {
    "url": "images/icon-mission.svg",
    "revision": "8d8ad25318c3b42170e20e20c3b8a59d"
  }, {
    "url": "images/icon-select.svg",
    "revision": "a69b3adfe9d5bd850f53c7a7bae3fce0"
  }, {
    "url": "images/icon-tiktok.svg",
    "revision": "6a4e200a23f568149ba7f37e204ebdb3"
  }, {
    "url": "images/icon-twitter.svg",
    "revision": "c9e615772be079abf601bafa792f89b3"
  }, {
    "url": "images/icon-vision.svg",
    "revision": "2a0cbfa840ce871914a13d5769309221"
  }, {
    "url": "images/Icon01.svg",
    "revision": "b2ade5fa2e65e39c747acfe0874f1411"
  }, {
    "url": "images/Icon02.svg",
    "revision": "505ca83a89276e8b93d5b6295aa08314"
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
    "revision": "feb283f6bc39ac6299295d44ac37e518"
  }, {
    "url": "images/login-bg-min.jpg",
    "revision": "3f554666fe7b480ef38ff202d1a2a328"
  }, {
    "url": "images/login-bg.jpg",
    "revision": "522886ccff74545621823a5562df5afa"
  }, {
    "url": "images/logo-footer.svg",
    "revision": "8eabf665b73136437bc0637da8574ff6"
  }, {
    "url": "images/logo-h.svg",
    "revision": "a006db7d6f319ab290876e5480a9fd98"
  }, {
    "url": "images/logo.png",
    "revision": "a3074dcdcb807c1b45ecd47cb33a8bfb"
  }, {
    "url": "images/logo.svg",
    "revision": "a006db7d6f319ab290876e5480a9fd98"
  }, {
    "url": "images/management-up.png",
    "revision": "bfc09c27fb3937dcb06a7372b52e9f9b"
  }, {
    "url": "images/map-image.png",
    "revision": "dd4f1e538b3d4cc05486f0efa7b714ef"
  }, {
    "url": "images/media.svg",
    "revision": "a86d8427c8da58a8eb8847354e5a2780"
  }, {
    "url": "images/mission-image.png",
    "revision": "4976bb0e19b0fc993462a76e9a4933a3"
  }, {
    "url": "images/mortage.svg",
    "revision": "37bc4c9bc2dbf01fca307f7dee03c8e0"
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
    "revision": "32fffebe9018d30d476a06cdc48b78cd"
  }, {
    "url": "images/platform-1.svg",
    "revision": "9ac64a6ea22ea55202ceb1216c7cf736"
  }, {
    "url": "images/platform-2.svg",
    "revision": "16c4c6457895fbef5bbc388b59882312"
  }, {
    "url": "images/platform-3.svg",
    "revision": "27f263ee7af5ca1f245b6cd85e5c7f22"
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
    "revision": "6d5bdb499f5f8256a8ad0c54e322c0dd"
  }, {
    "url": "images/quotation-a.svg",
    "revision": "7f3992949f5173adfb23d7d303e1ed6f"
  }, {
    "url": "images/quotation-b.svg",
    "revision": "09f91d7d3ce6d7cb23b3096104ad0e6d"
  }, {
    "url": "images/range-arrow.svg",
    "revision": "e9d9d4d933b48625d13f9fc556d38f3a"
  }, {
    "url": "images/residential.svg",
    "revision": "3b00a987bb4a239b4806e0a87a64db82"
  }, {
    "url": "images/scroll-up.svg",
    "revision": "6542e1ac837c6d077c3cbd76a87337b0"
  }, {
    "url": "images/search.svg",
    "revision": "8f2d2dd3f81bb58e08fe4b8e39640110"
  }, {
    "url": "images/similar.svg",
    "revision": "da09d51345e398651afd5b0a99a399b2"
  }, {
    "url": "images/slide-next.svg",
    "revision": "752865151ad564f02925253cfa586e74"
  }, {
    "url": "images/slide-prev.svg",
    "revision": "310a9862043a9ac4584af7b4b223fa32"
  }, {
    "url": "images/stats.svg",
    "revision": "67f0ac2c687d9c795e534913d5af2889"
  }, {
    "url": "images/swiper-next.svg",
    "revision": "32a0c388d9a7651668b50eef03797034"
  }, {
    "url": "images/swiper-prev.svg",
    "revision": "fbd37c38ac9e11cda9af0efa4607eaa0"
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
    "revision": "0eee793f237f53369e242de06001e3e3"
  }, {
    "url": "images/value-2.svg",
    "revision": "c1be4f75df4dd8975f58932a9d028ed9"
  }, {
    "url": "images/value-3.svg",
    "revision": "91b71b4e608fa2e7b8bcc66ab8948eac"
  }, {
    "url": "images/value-4.svg",
    "revision": "99b77fbb5e30039ec7416617addcc61e"
  }, {
    "url": "images/value-5.svg",
    "revision": "7f9fcb2f0e47efc26888b72e4f91c21d"
  }, {
    "url": "images/vision-image.png",
    "revision": "6f45412a9243b28fdf1a92ac74975c75"
  }, {
    "url": "images/whatsapp.svg",
    "revision": "a2f493254eb5b52b8c58ed2968d98ef9"
  }, {
    "url": "manifest.json",
    "revision": "9e00d3d643c8e73256f7fe3919d84c13"
  }], {});
  workbox.cleanupOutdatedCaches();

}));
//# sourceMappingURL=sw-dev.js.map
