/**
 * WishlistListings.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, June 27, 2024 at 09:58 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/WishlistListings.vue"
import bootstrap from "../bootstrap/WishlistListings"

const app = createApp("wishlistlistings", AppComponent)
bootstrap(app)
app.mount()
