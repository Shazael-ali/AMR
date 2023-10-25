/**
 * WishlistListings.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, October 25, 2023 at 04:05 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/WishlistListings.vue"
import bootstrap from "../bootstrap/WishlistListings"

const app = createApp("wishlistlistings", AppComponent)
bootstrap(app)
app.mount()
