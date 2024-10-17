/**
 * SimilarListings.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, July 18, 2024 at 04:16 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/SimilarListings.vue"
import bootstrap from "../bootstrap/SimilarListings"

const app = createApp("similarlistings", AppComponent)
bootstrap(app)
app.mount()
