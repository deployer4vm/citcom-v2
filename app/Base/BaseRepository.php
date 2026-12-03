<?php

namespace App\Base;

use Exception;

use Illuminate\Support\Traits\Macroable;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;

abstract class BaseRepository
{
    use Macroable;

    // default model
    protected $model;

    // list field yg dimasukan untuk search
    protected $searchField = ['name'];

    // blok class dependendency
    private $dependencyLoaded = []; // list instance dari class dependency yg telah diload
    protected $dependency = [];

    protected $autoResource = [];
    protected $autoResourceSearchField = [];

    protected $error = ''; // error message string
    protected $errorValidator = []; //error validator/request
    protected $errorCode = 0; // error code

    protected $triggerEvent = true;

    /**
     * Get
     * get class dependency
     * 
     * @param string $name
     * 
     * @return object
     */
    public function __get($name)
    {
        if (isset($this->dependency[$name])) {
            if (!isset($this->dependencyLoaded[$name])) {
                $this->dependencyLoaded[$name] = resolve($this->dependency[$name]);
            }

            return $this->dependencyLoaded[$name];
        }

        throw new Exception("Property $name is not defined");
    }

    /**
     * AUTO RESOURCE
     * =========================================================================
     */

    /**
     * Call
     * untuk call function seperti list, create, update dll
     *
     * @param mixed $name
     * @param mixed $arguments
     * 
     * @return mixed
     */
    public function __call($name, $arguments)
    {
        if (strpos($name, 'list') === 0) {
            return $this->_autoResourceList($name, $arguments);
        } else if (strpos($name, 'getModel') === 0) {
            return $this->_autoResourceGetModel($name, true);
        } else if (strpos($name, 'get') === 0) {
            return $this->_autoResourceGet($name, $arguments);
        } else if (strpos($name, 'create') === 0) {
            return $this->_autoResourceCreate($name, $arguments);
        } else if (strpos($name, 'update') === 0) {
            return $this->_autoResourceUpdate($name, $arguments);
        } else if (strpos($name, 'delete') === 0) {
            return $this->_autoResourceDelete($name, $arguments);
        } else if (strrpos($name, 'Exists')) {
            return $this->_autoResourceExists($name, $arguments);
        }

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * Resource Model
     * Untuk get model
     *
     * @param string $name
     *
     * @return Illuminate\Database\Eloquent\Model
     */
    protected function _autoResourceGetModel($name)
    {
        $model = substr($name, 8);

        return is_string($this->autoResource[$model])
                ? new $this->autoResource[$model]
                : $this->autoResource[$model];

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * Resource List
     *
     * @param string $name
     * @param array $arguments
     * 
     * @return array|Illuminate\Database\Eloquent\Model
     */
    protected function _autoResourceList($name, $arguments)
    {
        $model = substr($name, 4);
        if (isset($this->autoResource[$model])) {

            $filter = $arguments[0] ?? [];
            // jika tidak menyertakan searchfield maka gunakan default
            if (!isset($filter['searchField']))
                $filter['searchField'] = $this->autoResourceSearchField[$model]
                    ?? $this->searchField;

            return $this->_list(
                $this->{'getModel' . $model}(),
                $filter,
                $arguments[1] ?? 0,
                $arguments[2] ?? false,
                $arguments[3] ?? [],
                $arguments[4] ?? false
            );
        }

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * Resource Get
     *
     * @param string $name
     * @param array $arguments
     * 
     * @return Illuminate\Database\Eloquent\Model
     */
    protected function _autoResourceGet($name, $arguments)
    {
        $model = substr($name, 3);
        if (isset($this->autoResource[$model])) {
            return $this->_getOne(
                $this->{'getModel' . $model}(),
                $arguments[0] ?? null
            );
        }

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * Resource Create
     *
     * @param string $name
     * @param array $arguments
     * 
     * @return false|array
     */
    protected function _autoResourceCreate($name, $arguments)
    {
        $model = substr($name, 6);
        if (isset($this->autoResource[$model])) {
            $createModel = $this->{'getModel' . $model}();

            $data = $arguments[0] ?? [];
            $data = $this->_filterAllowField($data, Schema::getColumnListing($createModel->getTable()));
            
            return $this->_create($createModel, $data);
        }

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * Resource Update
     *
     * @param string $name
     * @param array $arguments
     * @return false|int
     */
    protected function _autoResourceUpdate($name, $arguments)
    {
        $model = substr($name, 6);
        if (isset($this->autoResource[$model])) {
            $updateModel = $this->{'getModel' . $model}();
            $data = $arguments[1] ?? [];

            $data = $this->_filterAllowField($data, Schema::getColumnListing($updateModel->getTable()));

            return $this->_update(
                $updateModel,
                $arguments[0] ?? null,
                $data
            );
        }

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * Resource Delete
     *
     * @param string $name
     * @param array $arguments
     * 
     * @return mixed
     */
    protected function _autoResourceDelete($name, $arguments)
    {
        $model = substr($name, 6);
        if (isset($this->autoResource[$model])) {
            return $this->_delete(
                $this->{'getModel' . $model}(),
                $arguments[0] ?? null
            );
        }

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * Resource Exists
     *
     * @param string $name
     * @param array $arguments
     * @return bool
     */
    protected function _autoResourceExists($name, $arguments)
    {
        $model = ucfirst(substr($name, 0, -6));
        if (isset($this->autoResource[$model])) {
            return $this->_exists(
                $this->{'getModel' . $model}(),
                $arguments[0] ?? null
            );
        }

        throw new Exception("Method " . $name . " is not defined");
    }

    /**
     * =========================================================================
     * AUTO RESOURCE
     */

    /**
     * UTILITY & OTHER
     * =========================================================================
     */

    /**
     * Clear error data
     *
     * @return void
     */
    public function clearError(): void
    {
        $this->error = '';
        $this->errorValidator = [];
        $this->errorCode = 0;
    }

    /**
     * Get error string
     *
     * @return string error string
     */
    public function error(): string
    {
        return $this->error;
    }

    /**
     * Get full error message in HTML format
     *
     * @return string Error Message
     */
    public function errorFull()
    {
        $errorValidator = '';
        if ($this->errorValidator) {
            $errorValidator = '<br><ul>' . implode("\n", array_map(function ($v) {
                return '<li>' . $v . '</li>';
            }, $this->errorValidator)) . '</ul>';
        }

        return $this->error . $errorValidator;
    }

    /**
     * Get error code
     *
     * @return int error code
     */
    public function errorCode(): int
    {
        return $this->errorCode;
    }

    /**
     * Get Default Eloquent Model
     *
     * @return Illuminate\Database\Eloquent\Model model
     */
    public function getModel(): Model
    {
        return $this->model;
    }

    /**
     * Set Default Model
     *
     * @param Model $model
     * 
     * @return void
     */
    public function setModel(Model $model): void
    {
        $this->model = $model;
    }

    /**
     * Enable Trigger Event
     *
     * @return void
     */
    public function enableEvent(): void
    {
        $this->triggerEvent = true;
    }

    /**
     * Disable Trigger Event
     *
     * @return void
     */
    public function disableEvent(): void
    {
        $this->triggerEvent = false;
    }

    /**
     * =========================================================================
     * UTILITY & OTHER
     */

    /**
     * MAIN FUNCTION
     * =========================================================================
     */

     /**
      * Check Field
     * Cek apakah key di $inputData ada semua di $availableFields
     *
     * @param array $inputData
     * @param array $availableFields
     *
     * @return bool
     */
    final protected function _checkField(array $inputData = [], $availableFields = null)
    {
        $collection = collect($inputData);

        return $collection->every(function ($value, $key) use ($availableFields) {
            return in_array($key, $availableFields);
        });
    }

    /**
     * Filter Allowed Field
     * Hapus semua item array $data yang tidak ada di $allowedFields.
     *
     * @param array $data
     * @param array $allowedFields
     *
     * @return array
     */
    protected function _filterAllowField(array $data = [], ?array $allowedFields = null)
    {
        $collection = collect($data);

        return $collection->filter(function ($value, $key) use ($allowedFields) {
            return in_array($key, $allowedFields);
        })->toArray();
    }

    /**
     * Filter Field
     * Hapus semua item array $data yang ada di $rejectedFields.
     *
     * @param array $data
     * @param array $rejectedFields
     * 
     * @return array
     */
    final protected function _filterField(array $data, $rejectedFields = null)
    {
        $collection = collect($data);

        return $collection->filter(function ($value, $key) use ($rejectedFields) {
            return !in_array($key, $rejectedFields);
        })->toArray();
    }

    /**
     * Filter Empty Field
     * hapus semua data yang value nya kosong
     *
     * @param array $data
     *
     * @return array
     */
    final protected function _filterEmptyField(array $data = [])
    {
        $collection = collect($data);

        return $collection->filter(function ($value, $key) {
            return !empty($value);
        })->toArray();
    }

    /**
     * Where
     * generate/build basic where function
     *
     * @param Model $model
     * @param array $where
     *
     * @return Illuminate\Database\Eloquent\Model
     */
    final protected function _where($model, $where)
    {
        // jika sudah kosong maka langsung kembalikan model nya
        if (empty($where)) return $model;

        // jika where di isi selain array maka asumsikan isinya adalah id table
        if (!is_array($where)) {
            $where = [['id', $where]];
        }

        // berarti sudah tidak nested, harusnya yang sudah tidak nested tidak masuk ke sini
        if (isset($where[0]) && !is_array($where[0]) && $where[0] != 'or') {
            $model = $this->__whereNotNested($model, $where);
        } else {
            $model = $this->__whereNested($model, $where);
        }

        return $model;
    }

    /**
     * Where Nested
     * helper untuk _where(), memproses array where yang masih nested
     *
     * @param Model $model
     * @param array $where
     *
     * @return Illuminate\Database\Eloquent\Model
     */
    private function __whereNested($model, $where)
    {
        foreach ($where as $value) {
            //jika value[1] tidak ada kemungkinan ada yang keliru input format, maka langsung tolak
            if (!is_array($value) || !array_key_exists(1, $value)) return $model;

            //jika sudah tidak nested maka langsung proses
            if (
                is_array($value)
                && !is_array($value[0])
                && strtolower($value[0]) != 'or'
            ) {
                $model = $this->__whereNotNested($model, $value);
                //jika masih nested maka process recursive lagi
            } else {
                $varWhere = 'where';
                //detek apakah or
                if (!is_array($value[0]) && strtolower($value[0]) == 'or') {
                    unset($value[0]);
                    $varWhere = 'orWhere';
                }
                $model = $model->$varWhere(function ($model) use ($value) {
                    $model = $this->_where($model, $value);
                });
            }
        }

        return $model;
    }

    /**
     * Where Not Nested
     * helper untuk _where(), memproses array where yang sudah tidak nested
     *
     * @param Model $model
     * @param array $where
     *
     * @return Illuminate\Database\Eloquent\Model
     */
    private function __whereNotNested($model, $where)
    {
        $op = '=';
        $field = $where[0];
        $isOr = false;

        if (stripos($where[0], 'or ') === 0) {
            $field = str_ireplace('or ', '', $where[0]);
            $isOr = true;
        }

        // jika ada 3 item berarti menyertakan operator nya juga
        if (count($where) == 3) {
            $op = $where[1];
            $dVal = $where[2];
        } else {
            $dVal = $where[1];
        }

        // jika valuenya array berarti diprses menggunakan IN
        if (is_array($dVal)) {
            if ($isOr) {
                if ($op == '=') {
                    $model = $model->orWhereIn($field, $dVal);
                } else {
                    $model = $model->orWhereNotIn($field, $dVal);
                }
            } else {
                if ($op == '=') {
                    $model = $model->whereIn($field, $dVal);
                } else {
                    $model = $model->whereNotIn($field, $dVal);
                }
            }
        } else {
            if ($isOr) {
                if ($dVal === 'NULL') {
                    $model = $model->orWhereNull($field);
                } else if ($dVal === 'NOT NULL') {
                    $model = $model->orWhereNotNull($field);
                } else {
                    $model = $model->orWhere($field, $op, $dVal);
                }
            } else {
                if ($dVal === 'NULL') {
                    $model = $model->whereNull($field);
                } else if ($dVal === 'NOT NULL') {
                    $model = $model->whereNotNull($field);
                } else {
                    $model = $model->where($field, $op, $dVal);
                }
            }
        }

        return $model;
    }

    /**
     * Search String
     * pemrosesan default search data berdasarkan $q string yg diinput
     *
     * @param Model $model
     * @param string $q query string
     * @param array $searchField
     *
     * @return Illuminate\Database\Eloquent\Model
     */
    final protected function _searchString($model, $q, $searchField = false)
    {
        $model = $model->where(function ($query) use ($q, $searchField) {
            foreach ($searchField as $value) {
                $query = $query->orWhere($value, 'LIKE', '%' . $q . '%');
            }
        });

        return $model;
    }

    /**
     * List
     * Default fungsi list data
     *
     * @param Model $model
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     *
     * @return Illuminate\Database\Eloquent\Model
     */
    final protected function _list(
        $model,
        array $filter = [],
        int $limit = 0,
        bool $withPaginate = true,
        array $orderBy = []
    ) {

        if (!empty($orderBy)) {
            if (!is_array($orderBy[0]))
                $orderBy = [$orderBy];

            foreach ($orderBy as $oBitem) {
                $model = $model->orderBy($oBitem[0], $oBitem[1]);
            }
        }

        $hiddenColumn = null;
        $appendAttribut = null;
        $idAsKey = false; // key di list data, apakah menggunakan ID atau urut array secara default saja
        if (!empty($filter)) {
            if (isset($filter['idAsKey'])) {
                $idAsKey = true;
                unset($filter['idAsKey']);
            }

            $model = $this->_filter($model, $filter);
            if (isset($filter['hiddenColumn'])) {
                $hiddenColumn = $filter['hiddenColumn'];
                unset($filter['hiddenColumn']);
            }

            if (isset($filter['append'])) {
                $appendAttribut = $filter['append'];
                unset($filter['append']);
            }

            unset($filter);
        }

        if ($withPaginate) {
            $model = $model->paginate($limit);
        } else {
            if ($limit > 0)
                $model = $model->limit($limit);

            $model = $model->get();
        }

        return $model;
    }

    /**
     * Filter
     * Penerapan Filter array ke Eloquent Model
     *
     * @param Model $model
     * @param array $filter
     * 
     * @return Illuminate\Database\Eloquent\Model
     */
    final protected function _filter($model, array $filter = [])
    {
        if (empty($model)) return $model;

        $qSearch = null;
        $searchField = null;

        if (isset($filter['with'])) {
            $model = $model->with($filter['with']);
            unset($filter['with']);
        }

        if (isset($filter['has'])) {
            $model = $model->has($filter['has']);
            unset($filter['has']);
        }

        if (empty($filter['q']))
            unset($filter['q']);

        //hiddenColumn digunakan di filter saat result
        if (isset($filter['hiddenColumn']) || empty($filter['hiddenColumn']))
            unset($filter['hiddenColumn']);

        //append digunakan di filter saat result
        if (isset($filter['append']))
            unset($filter['append']);

        if (empty($filter['searchField']))
            unset($filter['searchField']);

        if (isset($filter['q'])) {
            $qSearch = $filter['q'];
            unset($filter['q']);
        }

        if (isset($filter['searchField'])) {
            $searchField = $filter['searchField'];
            unset($filter['searchField']);
        }

        if (isset($filter['function'])) {
            $model = $filter['function']($model);
            unset($filter['function']);
        }

        if (isset($filter))
            $model = $this->_where($model, $filter);

        if ($qSearch) {
            $searchField = $searchField ? $searchField : $this->searchField;
            $model = $this->_searchString($model, $qSearch, $searchField);
        }

        return $model;
    }

    /**
     * Get One
     * Get 1 record data using Synapse Filter Array
     *
     * @param Model $model
     * @param array|int $filter
     *
     * @return false|array
     */
    final protected function _getOne($model, $filter)
    {
        if (empty($model)) return $model;
        
        if (!is_array($filter))
            $filter = ['id', $filter];

        $data = $this->_filter($model, $filter)->first();

        if ($data && isset($filter['append'])) {
            $data = $data->append($filter['append']);
        }
        return $data ? $data->toArray() : false;
    }

    /**
     * Get One Model
     * Get 1 record data using Array Where (not synapse defined filter array) and return the Eloquent Model instead of array
     *
     * @param Model $model
     * @param array|int $where
     *
     * @return false|Illuminate\Database\Eloquent\Model
     */
    final protected function _getOneModel($model, $where)
    {
        if (empty($model))
            return $model;

        //jika array berarti berisi where
        if (!is_array($where))
            $where = [['id', $where]];

        $data = $this->_where($model, $where);
        $data = $data->first();

        if (!$data)
            return false;

        return $data;
    }

    /**
     * Exists
     * Check if data exists
     *
     * @param Model $model
     * @param array|int $where
     *
     * @return bool
     */
    final protected function _exists($model, $where): bool
    {
        if (empty($model))
            return false;

        // jika array berarti berisi where
        if (!is_array($where))
            $where = ['id', $where];

        $data = $this->_where($model, $where);

        return $data->exists();
    }

    /**
     * Create
     * Insert new record and return the inserted data as array
     *
     * @param Model $model
     * @param array $data
     * 
     * @return false|array
     */
    final protected function _create($model, array $data)
    {
        $this->clearError();

        //get QueryExeption
        try {

            if (($result = $model->create($data))) {
                return $model->find($result->id)->toArray();
            }

        } catch (\Illuminate\Database\QueryException $ex) {
            $this->error = $ex->getMessage();
        }

        return false;
    }

    /**
     * Update
     *
     * @param Model $model
     * @param array|int $where
     * @param array $data
     *
     * @return bool|int
     */
    final protected function _update($model, $where, array $data)
    {
        $this->clearError();
        //get QueryExeption
        try {
            if (!is_array($where))
                $where = [['id', $where]];

            $model = $this->_where($model, $where);

            if ($model && $model->exists()) {
                $return = $model->update($data);
                return $return == null ? true : $return;
            } else {
                $this->error = __('lang.data_not_found');
            }
            
        } catch (\Illuminate\Database\QueryException $ex) {
            $this->error = $ex->getMessage();
        }

        return false;
    }

    /**
     * Delete
     *
     * @param Model $model
     * @param array|int $where
     *
     * @return bool
     */
    final protected function _delete($model, $where): bool
    {
        if (empty($model))
            return false;

        $model = $this->_where($model, $where);
        
        if ($model && $model->exists()) {
            if ($model->count() <= 0)
                return true;
            if ($model->delete())
                return true;
        } else {
            $this->error = __('global.data.not_found');
        }

        return false;
    }

    /**
     * =========================================================================
     * MAIN FUNCTION
     */

    /**
     * MODEL IMPLEMENTATION
     * =========================================================================
     */

    /**
     * Get List
     * method default untuk listing data model default
     *
     * @param array $filter
     * @param int $limit
     * @param bool $offset
     * @param array $orderBy
     *
     * @return array|null
     */
    public function getList(
        array $filter = [],
        int $limit = 0,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        return $this->_list($this->model, $filter, $limit, $withPaginate, $orderBy);
    }

    /**
     * Get One
     * method default untuk get 1 record data model utama
     *
     * @param array|int $where
     *
     * @return array|null
     */
    public function getOne($where)
    {
        return $this->_getOne($this->model, $where);
    }

    /**
     * Exists
     * cek apakah data yg dimaksud ada
     *
     * @param array|int $where
     *
     * @return bool
     */
    public function exists($where): bool
    {
        return $this->_exists($this->model, $where);
    }

    /**
     * Create
     * Create new data on default model
     *
     * @param array $data
     *
     * @return array|null
     */
    public function create(array $data)
    {
        return $this->_create($this->model, $data);
    }

    /**
     * Update
     * Update data on default model
     *
     * @param array|integer $key
     * @param array $data
     *
     * @return null|integer
     */
    public function update($where, array $updatedData)
    {
        return $this->_update($this->model, $where, $updatedData);
    }

    /**
     * Delete
     * Delete data on default model
     *
     * @param bool
     */
    public function delete($where): bool
    {
        return $this->_delete($this->model, $where);
    }

    /**
     * =========================================================================
     * MODEL IMPLEMENTATION
     */

    /**
     * List Language
     * 
     * @param bool $isMultiple
     * 
     * @return array
     */
    public function listLanguage($isMultiple = false): array
    {
        $default = App::getLocale();
        $lang = [$default => config('cmsConfig.system.language.list')[$default]];
        if ($isMultiple) {
            $lang = config('cmsConfig.system.language.list');
        }

        return $lang;
    }
}
