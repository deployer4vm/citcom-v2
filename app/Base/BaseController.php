<?php

namespace App\Base;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as LaravelBaseController;
use Illuminate\Support\Facades\Session;

class BaseController extends LaravelBaseController
{
    use AuthorizesRequests;
    use DispatchesJobs;
    use ValidatesRequests;

    const MESSAGE_TYPE_SUCCESS = "success";
    const MESSAGE_TYPE_INFO = "info";
    const MESSAGE_TYPE_WARNING = "warning";
    const MESSAGE_TYPE_DANGER = "danger";
    
    private $requestPrepareClass = [['\App\Base\DefaultRequestPrepare', 'prepare']];

    /**
     * default response
     * 
     * @var array
     */
    protected $output = [
        'http_code' => 200,
        'status' => 200,
        'message' => '',
        'message_type' => 'info',
        'data' => null,
        'params' => null,
        'viewdata' => null,
        'errors' => null,
    ];

    /**
     * apakah seluruh variable diwrap/grupping ke variable $viewWrapVarName
     *
     * @var bool
     */
    protected $isViewVarWraped = false;

     /**
     * nama variable wrap/grouping,
     * untuk data berbentuk list array,
     * jadi di view akan jadi output->output['data'][VAR_NAME] dan di api akan jadi output->output['data']
     *
     * @var string
     */
    protected $viewWrapVarName = 'data'; //

    // default response paramter
    protected $response = '';
    // nama class responsable
    private $responsableClass = '\App\Base\DefaultResponse';
    // force output menjadi api atau web
    private $forceOutput = 0; // 0 auto, 1 WEB, 2 API

    /**
     * Set Data
     * $this->output['data']
     *
     * @param mixed $data
     * 
     * @return $this
     */
    public function setData($data)
    {
        $this->output['data'] = $data;

        return $this;
    }

    /**
     * Set Params
     * $this->output['params']
     *
     * @param array $params
     * 
     * @return $this
     */
    public function setParams(array $params)
    {
        $this->output['params'] = $params;

        return $this;
    }
    
    /**
     * Merge Params
     * $this->output['params']
     *
     * @param array $params
     * 
     * @return $this
     */
    public function mergeParams(array $params)
    {
        $this->output['params'] = recuresive_array_merge($this->output['params'], $params);

        return $this;
    }

    /**
     * Get Params
     * $this->output['params']
     * 
     * @param mixed $paramKey
     *
     * @return array 
     */
    public function getParams($paramKey = false): array
    {
        return $paramKey ? $this->output['params'][$paramKey] : $this->output['params'];
    }

    /**
     * Set Message
     * untuk set data $this->output['message'] dan $this->output['message_info']
     *
     * @param string $message
     * @param string $type : info, warning, danger
     * 
     * @return $this
     */
    public function setMessage($message, $type = self::MESSAGE_TYPE_INFO)
    {
        $this->output['message'] = $message;
        $this->output['message_type'] = $type;

        return $this;
    }

    /**
     * Set Warning Status Output
     *
     * @param string $message
     * @param string $type 'success','warning','info','warning','danger'
     * @param int $httpCode http response code
     * @param int $status status code
     * @param mixed $error
     * @param mixed $response
     * 
     * @return void
     */
    public function setWarning(
        $message,
        $type = self::MESSAGE_TYPE_WARNING,
        $httpCode = 400,
        $status = false,
        $error = false,
        $response = null
    ): void {
        if ($status === false) $status = $httpCode;

        $this->output['http_code'] = $httpCode;
        $this->output['status'] = $status;
        $this->output['message'] = $message;
        $this->output['message_type'] = empty($type) ? self::MESSAGE_TYPE_WARNING : $type;
        $this->output['errors'] =
            $error === true || $error === 1 || $error === false
                ? [true]
                : (empty($error)?[true]:$error);

        if (!is_null($response)) {
            $this->response =
                $response === true || $response === 1 || $response === false
                    ? redirect(url()->previous())->withInput()
                    : $response;
        }

        if ($this->isWebCall() && $this->forceOutput != 2) {
            Session::put('alert', [
                'type' => $type,
                'message' => $message,
            ]);
        }
    }

    /**
     * Set Error Output
     *
     * @param string $message
     * @param mixed $error
     * @param integer $httpCode
     * @param bool|integer $status
     * @param mixed $response
     * 
     * @return void
     */
    public function setError(
        $message,
        $error = false,
        $httpCode = 400,
        $status = false,
        $response = null
    ): void {
        if($status===false)$status=$httpCode;
        
        $this->setWarning($message, self::MESSAGE_TYPE_DANGER, $httpCode, $status, $error, $response);
    }

    /**
     * set alert view
     *
     * @param string $message
     * @param string $type 'warning','info','warning','danger'
     * 
     * @return void
     */
    public function setAlert($message, $type = self::MESSAGE_TYPE_INFO): void
    {
        $this->setWarning($message, $type, '200');
    }

    /**
     * Get List Param
     * generate/get default parameter di resource listing, yang akan dipassing juga ke output
     *
     * @param bool $mergeToParam
     * @param array $mergeParam
     * @param bool $mergeType
     * 
     * @return array
     */
    final protected function getListParam(
        bool $mergeToParam = true,
        array $mergeParam = [],
        bool $mergeType = true
    ): array {
        $params = [
            'all' => request()->except([
                'limit',
                'offset',
                'orderBy',
                'orderType',
                'q',
                'append',
                'with',
                'has',
                'view_import',
                'import_id',
                'page'
            ]),
            'query' => [ // parameter yang dipassing di URL, termasuk juga parameter filter, untuk di passing ke pagination juga
                'limit' => request()->input('limit', 10),
                'offset' => request()->input('offset', 0),
            ],
            'filter' => [], // parameter filter ke method repo listing nya
            'orderBy' => [],
        ];

        //jika menyertakan orderBy
        if (request()->input('orderBy', null) || request()->input('orderType', null)) {
            $params['query']['orderBy'] = request()->input('orderBy', 'id');
            $params['query']['orderType'] = request()->input('orderType', 'ASC');
            $params['orderBy'] = [
                $params['query']['orderBy'],
                $params['query']['orderType']
            ];
        }

        //jika menyertakan query string
        if (request()->input('q', null)) {
            $params['filter']['q'] = $params['query']['q'] = request()->input('q', '');
        }

        //jika menyertakan with
        if (request()->input('with', null)) {
            $params['filter']['with'] = $params['query']['with'] = request()->input('with', []);
        }

        //jika menyertakan with
        if (request()->input('has', null)) {
            $params['filter']['has'] = $params['query']['has'] = request()->input('has', []);
        }

        //jika menyertakan append
        if (request()->input('append', null)) {
            $params['filter']['append'] = $params['query']['append'] = request()->input('append', []);
        }

        //jika parameter dimerge langsung dengan query dan filter
        if (!empty($params['all'])) {
            foreach ($params['all'] as $key => $param) {
                if (
                    empty($mergeParam) || 
                    ($mergeType && !in_array($key, $mergeParam)) ||
                    (!$mergeType && in_array($key, $mergeParam))
                ) {
                    $params['query'][$key] = $param;
                    if (
                        isset($param[0])
                        && in_array(strtoupper($param[0]), ['LIKE', '!=', '<', '<=', '>', '>='])
                    ) {
                        $params['filter'][] = [$key, $param[0], $param[1]];
                    } else {
                        $params['filter'][] = [$key, $param];
                    }
                }
            }
        }

        //detek import
        if (request()->input('view_import', 0) != 0) {
            $params['filter']['view_import'] = request()->input('view_import');
            $params['query']['view_import'] = request()->input('view_import');
            $params['filter']['import_id'] = request()->input('import_id', 0);
            $params['query']['import_id'] = request()->input('import_id', 0);
        }

        return $params;
    }

    /**
     * Build Params
     * Otomatisasi `$this->output['params'] = $this->getListParam();`
     *
     * @param bool $mergeParam
     * @param array $mergeExcept
     * 
     * @return void
     */
    public function buildParams(
        bool $mergeToParam = true,
        array $mergeParam = [],
        bool $mergeType = true
    ): void {
        $this->setParams($this->getListParam($mergeToParam, $mergeParam, $mergeType));
    }

    /**
     * Has Referer
     * cek apakah request dari ifframe atau bukan
     *
     * @return bool
     */
    // @SuppressWarnings(PHPMD.Superglobals)
    protected function hasReferer(): bool
    {
        return isset($_SERVER['HTTP_REFERER']) ? true : false;
    }

    /**
     * Is API Call
     * cek apakah request API
     *
     * @return bool
     */
    protected function isApiCall()
    {
        return request()->wantsJson() ? true : false;
    }

    /**
     * Is AJAX Call
     * cek apakah request Ajax
     *
     * @return bool
     */
    protected function isAjaxCall(): bool
    {
        return request()->ajax() ? true : false;
    }

    /**
     * Is WEB Call
     * cek apakah request WEB
     *
     * @return bool
     */
    protected function isWebCall(): bool
    {
        return !(request()->ajax() || request()->wantsJson()) ? true : false;
    }

    /**
     * Force Api Output
     * bypass output responsable menjadi API (JSON) menghiraukan request yg masuk
     * 
     * @return void
     */
    protected function forceApiOutput(): void
    {
        $this->forceOutput = 2;
    }

    /**
     * bypass output responsable menjadi WEB menghiraukan request yg masuk
     * 
     * @return void
     */
    protected function forceWebOutput(): void
    {
        $this->forceOutput = 1;
    }

    /**
     * Set Request Class
     * Set $this->requestPrepareClass
     *
     * @param string $requestPrepareClass RequestPrepare Class
     * @param string $methodeName methodeName Class
     * 
     * @return $this
     */
    protected function setRequestClass($requestPrepareClass, $methodeName = 'prepare')
    {
        $this->requestPrepareClass[] = [
            $requestPrepareClass,
            $methodeName
        ];

        return $this;
    }

    /**
     * Prepare
     * Initialize auto request preparation
     * 
     * @param Controller $controller        isi dengan $this dari controller
     * @param Request $request              isi dengan $request dari controller
     * @param Boolead $isListRequest        true jika request list, false input general
     * @param False|Array $requestClass     jika ingin setRequestClass langsung
     */
    protected function prepare(&$request, $isListRequest = false, $requestClass = false)
    {
        if ($requestClass)
            $this->setRequestClass($requestClass[0], $requestClass[1]);

        $idx = count($this->requestPrepareClass) == 1 ? 0 : 1;
        $isOnController = $this->requestPrepareClass[$idx][0] == get_class($this);
        if (($isOnController ? $this : (new $this->requestPrepareClass[$idx][0]))->{$this->requestPrepareClass[$idx][1]}(
            $this,
            $request,
            $isListRequest
        ))
            return true;

        return false;
    }

    /**
     * Set Responsable Class
     * Set $this->responsableClass
     *
     * @param string Responsable Class
     * 
     * @return $this
     */
    protected function setResponsableClass($responsableClass)
    {
        $this->responsableClass = $responsableClass;

        return $this;
    }

    /**
     * Done
     * Return Output/Response
     *
     * @param mixed $response
     *
     * @return \App\Base\responsableClass
     */
    // @SuppressWarnings(PHPMD.boolArgumentFlag)
    protected function done($response = false)
    {
        if ($response) {
            $this->response = $response;
        }

        return new $this->responsableClass(
            $this->output,
            $this->response,
            $this->forceOutput,
            $this->isViewVarWraped,
            $this->viewWrapVarName
        );
    }

    /**
     * Redirect Form
     *
     * @param string $route
     * @param array input
     */
    protected function redirectForm(string $route, array $input)
    {
        $redir = redirect()->route($route, (isset($input['query']) ? $input['query'] : []));
        if (isset($input['action']) && $input['action'] == 'back') {
            $redir = redirect()->back();
        }

        return $redir;
    }

    /**
     * List Language
     * 
     * @return array
     */
    public function listLanguage(): array
    {
        $langs = [config('cmsConfig.system.language.list')[config('cmsConfig.system.language.default')]];
        if (config('cmsConfig.system.language.multiple'))
            $langs = config('cmsConfig.system.language.list');
        
        return $langs;
    }
}