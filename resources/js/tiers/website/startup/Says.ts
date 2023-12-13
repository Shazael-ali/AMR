/**
 * Says.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, December 13, 2023 at 09:48 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Says.vue"
import bootstrap from "../bootstrap/Says"

const app = createApp("says", AppComponent)
bootstrap(app)
app.mount()
