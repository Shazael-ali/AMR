/**
 * ContactPagination.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, January 3, 2024 at 11:16 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ContactPagination.vue"
import bootstrap from "../bootstrap/ContactPagination"

const app = createApp("contactpagination", AppComponent)
bootstrap(app)
app.mount()
