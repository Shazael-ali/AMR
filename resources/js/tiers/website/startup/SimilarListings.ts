/**
 * SimilarListings.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, November 1, 2023 at 03:56 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/SimilarListings.vue"
import bootstrap from "../bootstrap/SimilarListings"

const app = createApp("similarlistings", AppComponent)
bootstrap(app)
app.mount()
